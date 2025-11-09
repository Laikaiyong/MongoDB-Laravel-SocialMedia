<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        echo "\n🌱 Seeding social media database...\n";

        // Get MongoDB connection
        $db = DB::connection('mongodb')->getDatabase();

        // Clear existing data
        echo "🗑️  Clearing existing data...\n";
        $db->users->deleteMany([]);
        $db->posts->deleteMany([]);
        $db->comments->deleteMany([]);
        $db->likes->deleteMany([]);

        // Create test user
        echo "📝 Creating test user...\n";
        $testUserData = [
            'username' => 'test.user',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'profile' => [
                'full_name' => 'Test User',
                'bio' => 'This is a test account for demonstrating the MongoDB social media app',
                'avatar' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=test',
                'website' => 'https://example.com',
                'location' => 'Test City, Test Country',
            ],
            'stats' => [
                'posts_count' => 0,
                'followers_count' => 0,
                'following_count' => 0,
            ],
            'following_ids' => [],
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
        $testResult = $db->users->insertOne($testUserData);
        $testUser = $db->users->findOne(['_id' => $testResult->getInsertedId()]);

        // Create additional users
        echo "👥 Creating 20 users...\n";
        $users = [];
        for ($i = 1; $i <= 20; $i++) {
            $firstName = fake()->firstName();
            $lastName = fake()->lastName();
            $userData = [
                'username' => strtolower($firstName . '.' . $lastName . fake()->numberBetween(100, 9999)),
                'email' => fake()->unique()->safeEmail(),
                'password' => Hash::make('password'),
                'profile' => [
                    'full_name' => $firstName . ' ' . $lastName,
                    'bio' => fake()->sentence(10),
                    'avatar' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . fake()->uuid(),
                    'website' => fake()->url(),
                    'location' => fake()->city() . ', ' . fake()->country(),
                ],
                'stats' => [
                    'posts_count' => 0,
                    'followers_count' => 0,
                    'following_count' => 0,
                ],
                'following_ids' => [],
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $result = $db->users->insertOne($userData);
            $user = $db->users->findOne(['_id' => $result->getInsertedId()]);
            $users[] = $user;
        }
        $allUsers = array_merge([$testUser], $users);

        // Create following relationships
        echo "🔗 Creating following relationships...\n";
        foreach ($allUsers as $user) {
            $followingIds = [];
            $randomCount = fake()->numberBetween(3, 8);
            $otherUsers = array_filter($allUsers, fn($u) => $u->_id != $user->_id);
            shuffle($otherUsers);
            $randomUsers = array_slice($otherUsers, 0, $randomCount);

            foreach ($randomUsers as $followUser) {
                $followingIds[] = $followUser->_id;
            }

            $followerCount = 0;
            foreach ($allUsers as $u) {
                $followingIds = (array) ($u->following_ids ?? []);
                if (in_array($user->_id, $followingIds)) {
                    $followerCount++;
                }
            }

            $db->users->updateOne(
                ['_id' => $user->_id],
                ['$set' => [
                    'following_ids' => $followingIds,
                    'stats' => [
                        'posts_count' => 0,
                        'followers_count' => $followerCount,
                        'following_count' => count($followingIds),
                    ],
                ]]
            );
        }

        // Create posts
        echo "📰 Creating posts...\n";
        $posts = [];
        foreach ($allUsers as $user) {
            $postCount = fake()->numberBetween(2, 5);
            for ($i = 0; $i < $postCount; $i++) {
                $postData = [
                    'user_id' => $user->_id,
                    'content' => fake()->paragraph(5),
                    'stats' => [
                        'likes_count' => 0,
                        'comments_count' => 0,
                        'shares_count' => 0,
                    ],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $result = $db->posts->insertOne($postData);
                $post = $db->posts->findOne(['_id' => $result->getInsertedId()]);
                $posts[] = $post;
            }

            // Update user post count
            $db->users->updateOne(
                ['_id' => $user->_id],
                ['$set' => [
                    'stats.posts_count' => $postCount,
                ]]
            );
        }

        // Create comments on posts
        echo "💬 Creating comments...\n";
        foreach ($posts as $post) {
            $commentCount = fake()->numberBetween(0, 10);

            for ($i = 0; $i < $commentCount; $i++) {
                $randomUser = $allUsers[array_rand($allUsers)];

                $commentData = [
                    'post_id' => $post->_id,
                    'user_id' => $randomUser->_id,
                    'parent_id' => null,
                    'content' => fake()->sentence(20),
                    'likes_count' => fake()->numberBetween(0, 20),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $result = $db->comments->insertOne($commentData);
                $comment = $db->comments->findOne(['_id' => $result->getInsertedId()]);

                // Create replies
                if (fake()->boolean(30)) {
                    $replyCount = fake()->numberBetween(1, 3);
                    for ($j = 0; $j < $replyCount; $j++) {
                        $replyUser = $allUsers[array_rand($allUsers)];
                        $replyData = [
                            'post_id' => $post->_id,
                            'user_id' => $replyUser->_id,
                            'parent_id' => $comment->_id,
                            'content' => fake()->sentence(15),
                            'likes_count' => fake()->numberBetween(0, 10),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                        $db->comments->insertOne($replyData);
                    }
                }
            }

            // Update post comment count
            $commentCount = $db->comments->countDocuments([
                'post_id' => $post->_id,
                'parent_id' => null,
            ]);
            $db->posts->updateOne(
                ['_id' => $post->_id],
                ['$set' => [
                    'stats.comments_count' => $commentCount,
                ]]
            );
        }

        // Create likes
        echo "👍 Creating likes...\n";
        foreach ($posts as $post) {
            $likeCount = fake()->numberBetween(5, 100);
            $randomIndices = array_rand($allUsers, min($likeCount, count($allUsers)));
            if (!is_array($randomIndices)) {
                $randomIndices = [$randomIndices];
            }

            foreach ($randomIndices as $idx) {
                $user = $allUsers[$idx];
                $likeData = [
                    'user_id' => $user->_id,
                    'likeable_type' => 'App\\Models\\Post',
                    'likeable_id' => $post->_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $db->likes->insertOne($likeData);
            }

            // Update post like count
            $likesCount = $db->likes->countDocuments([
                'likeable_id' => $post->_id,
                'likeable_type' => 'App\\Models\\Post',
            ]);
            $db->posts->updateOne(
                ['_id' => $post->_id],
                ['$set' => [
                    'stats.likes_count' => $likesCount,
                ]]
            );
        }

        echo "\n✅ Database seeded successfully!\n";
        echo "📊 Summary:\n";
        echo "   - Users: " . $db->users->countDocuments([]) . "\n";
        echo "   - Posts: " . $db->posts->countDocuments([]) . "\n";
        echo "   - Comments: " . $db->comments->countDocuments([]) . "\n";
        echo "   - Likes: " . $db->likes->countDocuments([]) . "\n";
    }
}
