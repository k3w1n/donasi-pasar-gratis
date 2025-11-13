<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Factory;

class TestFirebaseController extends Controller
{
    /**
     * Get Firebase Factory dengan Database URL yang Benar (ASIA REGION)
     */
    private function getFirebaseFactory()
    {
        return (new Factory)
            ->withServiceAccount(storage_path('app/firebase/firebase-credentials.json'))
            ->withDatabaseUri('https://donasi-pasar-gratis-default-rtdb.asia-southeast1.firebasedatabase.app');
    }

    /**
     * Test Firebase Realtime Database Connection
     */
    public function testConnection()
    {
        try {
            // Gunakan factory dengan URL yang benar (Asia region)
            $factory = $this->getFirebaseFactory();

            // Get Realtime Database instance
            $database = $factory->createDatabase();

            // Write test data
            $testData = [
                'message' => 'Hello from Laravel!',
                'timestamp' => now()->toDateTimeString(),
                'status' => 'success',
                'version' => 'v1.0',
                'region' => 'asia-southeast1 (Singapore)',
                'database_url' => 'https://donasi-pasar-gratis-default-rtdb.asia-southeast1.firebasedatabase.app'
            ];

            $database->getReference('test_connection')->set($testData);

            // Read test data back
            $data = $database->getReference('test_connection')->getValue();

            return response()->json([
                'success' => true,
                'message' => 'Firebase Realtime Database connection successful!',
                'data' => $data,
                'info' => 'Data has been written to Firebase Realtime Database',
                'database_url_used' => 'https://donasi-pasar-gratis-default-rtdb.asia-southeast1.firebasedatabase.app'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Firebase connection failed!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test Firebase Authentication
     */
    public function testAuth()
    {
        try {
            $factory = (new Factory)
                ->withServiceAccount(storage_path('app/firebase/firebase-credentials.json'));

            $auth = $factory->createAuth();

            // List users (max 10)
            $users = $auth->listUsers($maxResults = 10);

            $userList = [];
            foreach ($users as $user) {
                $userList[] = [
                    'uid' => $user->uid,
                    'email' => $user->email ?? 'No email',
                    'displayName' => $user->displayName ?? 'No name',
                    'created' => $user->metadata->createdAt ? $user->metadata->createdAt->format('Y-m-d H:i:s') : 'Unknown',
                ];
            }

            return response()->json([
                'success' => true,
                'message' => 'Firebase Auth connection successful!',
                'total_users' => count($userList),
                'users' => $userList
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Firebase Auth connection failed!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test Firebase Cloud Messaging (FCM v1 API)
     */
    public function testFCM()
    {
        try {
            $factory = (new Factory)
                ->withServiceAccount(storage_path('app/firebase/firebase-credentials.json'));

            $messaging = $factory->createMessaging();

            return response()->json([
                'success' => true,
                'message' => 'Firebase Cloud Messaging (FCM) initialized successfully!',
                'info' => 'FCM v1 API is ready to use.',
                'note' => 'To send notification, you need a device FCM token from Android app'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'FCM initialization failed!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test Firebase Storage
     */
    public function testStorage()
    {
        try {
            $factory = (new Factory)
                ->withServiceAccount(storage_path('app/firebase/firebase-credentials.json'));

            $storage = $factory->createStorage();
            $bucket = $storage->getBucket();

            return response()->json([
                'success' => true,
                'message' => 'Firebase Storage initialized successfully!',
                'bucket_name' => $bucket->name(),
                'info' => 'Ready to upload images (photos of donated items)'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Firebase Storage initialization failed!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Comprehensive Firebase Test (WITHOUT Firestore)
     */
    public function testAll()
    {
        $results = [
            'realtime_database' => null,
            'authentication' => null,
            'cloud_messaging' => null,
            'storage' => null,
        ];

        // Test Realtime Database
        try {
            $factory = $this->getFirebaseFactory();
            $database = $factory->createDatabase();

            $database->getReference('test')->set([
                'status' => 'ok',
                'timestamp' => now()->toDateTimeString(),
                'region' => 'asia-southeast1'
            ]);
            $results['realtime_database'] = '✅ Connected & Working (Singapore Region)';
        } catch (\Exception $e) {
            $results['realtime_database'] = '❌ Error: ' . substr($e->getMessage(), 0, 100);
        }

        // Test Authentication
        try {
            $factory = (new Factory)
                ->withServiceAccount(storage_path('app/firebase/firebase-credentials.json'));

            $auth = $factory->createAuth();
            $auth->listUsers(1);
            $results['authentication'] = '✅ Connected & Working';
        } catch (\Exception $e) {
            $results['authentication'] = '❌ Error: ' . substr($e->getMessage(), 0, 100);
        }

        // Test Cloud Messaging
        try {
            $factory = (new Factory)
                ->withServiceAccount(storage_path('app/firebase/firebase-credentials.json'));

            $messaging = $factory->createMessaging();
            $results['cloud_messaging'] = '✅ Initialized (FCM v1 API)';
        } catch (\Exception $e) {
            $results['cloud_messaging'] = '❌ Error: ' . substr($e->getMessage(), 0, 100);
        }

        // Test Storage
        try {
            $factory = (new Factory)
                ->withServiceAccount(storage_path('app/firebase/firebase-credentials.json'));

            $storage = $factory->createStorage();
            $bucket = $storage->getBucket();
            $results['storage'] = '✅ Connected (' . $bucket->name() . ')';
        } catch (\Exception $e) {
            $results['storage'] = '❌ Error: ' . substr($e->getMessage(), 0, 100);
        }

        // Count successes
        $successCount = 0;
        foreach ($results as $result) {
            if (strpos($result, '✅') !== false) {
                $successCount++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Firebase comprehensive test completed',
            'summary' => "$successCount out of 4 services working",
            'results' => $results,
            'database_region' => 'asia-southeast1 (Singapore)',
            'note' => 'Firestore skipped - Realtime Database is sufficient for this project'
        ]);
    }

    /**
     * Example: Write Donation Data to Realtime Database
     */
    public function testWriteDonation()
    {
        try {
            // Gunakan factory dengan URL yang benar (Asia region)
            $factory = $this->getFirebaseFactory();
            $database = $factory->createDatabase();

            // Sample donation data
            $donationData = [
                'donor_name' => 'John Doe',
                'item_category' => 'Pakaian',
                'quantity' => 5,
                'condition' => 'Layak Pakai',
                'photo_url' => 'https://example.com/photo.jpg',
                'location' => [
                    'lat' => -6.9175,
                    'lng' => 107.6191,
                    'address' => 'Bandung, Jawa Barat'
                ],
                'status' => 'pending',
                'created_at' => now()->toDateTimeString(),
                'region' => 'asia-southeast1'
            ];

            // Write to donations/{donation_id}
            $newDonation = $database->getReference('donations')->push($donationData);
            $donationId = $newDonation->getKey();

            // Read back
            $savedData = $database->getReference('donations/' . $donationId)->getValue();

            return response()->json([
                'success' => true,
                'message' => 'Sample donation data written successfully!',
                'donation_id' => $donationId,
                'data' => $savedData,
                'database_url_used' => 'https://donasi-pasar-gratis-default-rtdb.asia-southeast1.firebasedatabase.app',
                'database_region' => 'asia-southeast1 (Singapore)'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to write donation data!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Debug: Check Database URL yang Digunakan
     */
    public function debugDatabaseUrl()
    {
        try {
            // Coba baca dari .env
            $envUrl = env('FIREBASE_DATABASE_URL', 'NOT SET');
            $configUrl = config('firebase.database.url', 'NOT SET');

            // Coba dengan URL hardcoded (Asia region)
            $factory = $this->getFirebaseFactory();
            $database = $factory->createDatabase();

            // Test write
            $database->getReference('debug_test')->set([
                'timestamp' => now()->toDateTimeString(),
                'status' => 'Database URL is working!',
                'region' => 'asia-southeast1'
            ]);

            return response()->json([
                'success' => true,
                'env_url' => $envUrl,
                'config_url' => $configUrl,
                'hardcoded_url' => 'https://donasi-pasar-gratis-default-rtdb.asia-southeast1.firebasedatabase.app',
                'test_write' => 'Success',
                'database_region' => 'asia-southeast1 (Singapore)',
                'recommendation' => 'Use hardcoded URL in controller (withDatabaseUri method)'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'env_url' => env('FIREBASE_DATABASE_URL', 'NOT SET'),
                'config_url' => config('firebase.database.url', 'NOT SET')
            ], 500);
        }
    }
}
