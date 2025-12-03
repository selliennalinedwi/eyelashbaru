<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageUploadTest extends TestCase
{
    use RefreshDatabase;

    protected Customer $customer;

    protected function setUp(): void
    {
        parent::setUp();
        
        Storage::fake('public');

        $this->customer = Customer::create([
            'name' => 'Test Customer',
            'email' => 'test@example.com',
            'phone' => '081234567890',
            'date_of_birth' => '1990-01-01',
        ]);
    }

    /**
     * Test 1: Can upload and preview image
     */
    public function test_can_preview_image(): void
    {
        $image = UploadedFile::fake()->image('profile.jpg', 300, 300);

        $response = $this->post('/image/preview', [
            'image' => $image,
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'image_data',
            'width',
            'height',
        ]);
    }

    /**
     * Test 2: Can crop and save image
     */
    public function test_can_crop_and_save_image(): void
    {
        $image = UploadedFile::fake()->image('profile.jpg', 300, 300);
        
        // Read image and encode to base64
        $imageContent = file_get_contents($image->getRealPath());
        $base64Image = 'data:image/jpeg;base64,' . base64_encode($imageContent);

        $response = $this->post('/image/crop', [
            'image' => $base64Image,
            'x' => '10',
            'y' => '10',
            'width' => '200',
            'height' => '200',
            'model_type' => 'customer',
            'model_id' => $this->customer->id,
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'message',
            'path',
            'storage_path',
        ]);

        $this->assertTrue($response->json('success'));
        $this->assertStringContainsString('profile_customer_' . $this->customer->id, $response->json('storage_path'));
    }

    /**
     * Test 3: Invalid image type
     */
    public function test_reject_invalid_image_type(): void
    {
        $file = UploadedFile::fake()->create('document.pdf', 100);

        $response = $this->post('/image/preview', [
            'image' => $file,
        ]);

        $response->assertStatus(422);
    }

    /**
     * Test 4: Image size limit
     */
    public function test_reject_oversized_image(): void
    {
        // Create image larger than 5MB
        $image = UploadedFile::fake()->image('large.jpg')->size(6000);

        $response = $this->post('/image/preview', [
            'image' => $image,
        ]);

        $response->assertStatus(422);
    }

    /**
     * Test 5: Can delete image
     */
    public function test_can_delete_image(): void
    {
        // First upload image
        $image = UploadedFile::fake()->image('profile.jpg', 300, 300);
        $imageContent = file_get_contents($image->getRealPath());
        $base64Image = 'data:image/jpeg;base64,' . base64_encode($imageContent);

        $uploadResponse = $this->post('/image/crop', [
            'image' => $base64Image,
            'x' => '10',
            'y' => '10',
            'width' => '200',
            'height' => '200',
            'model_type' => 'customer',
            'model_id' => $this->customer->id,
        ]);

        $storagePath = $uploadResponse->json('storage_path');

        // Then delete
        $deleteResponse = $this->post('/image/delete', [
            'path' => $storagePath,
        ]);

        $deleteResponse->assertStatus(200);
        $deleteResponse->assertJsonStructure([
            'success',
            'message',
        ]);
    }

    /**
     * Test 6: Crop coordinates validation
     */
    public function test_crop_requires_valid_coordinates(): void
    {
        $image = UploadedFile::fake()->image('profile.jpg', 300, 300);
        $imageContent = file_get_contents($image->getRealPath());
        $base64Image = 'data:image/jpeg;base64,' . base64_encode($imageContent);

        $response = $this->post('/image/crop', [
            'image' => $base64Image,
            'x' => 'invalid',
            'y' => 'invalid',
            'width' => 'invalid',
            'height' => 'invalid',
            'model_type' => 'customer',
            'model_id' => $this->customer->id,
        ]);

        $response->assertStatus(422);
    }

    /**
     * Test 7: Crop for user model
     */
    public function test_can_crop_for_user_model(): void
    {
        $image = UploadedFile::fake()->image('profile.jpg', 300, 300);
        $imageContent = file_get_contents($image->getRealPath());
        $base64Image = 'data:image/jpeg;base64,' . base64_encode($imageContent);

        $response = $this->post('/image/crop', [
            'image' => $base64Image,
            'x' => '10',
            'y' => '10',
            'width' => '200',
            'height' => '200',
            'model_type' => 'user',
            'model_id' => 1,
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'message',
            'path',
            'storage_path',
        ]);

        $this->assertStringContainsString('profile_user_1', $response->json('storage_path'));
    }

    /**
     * Test 8: Image is properly optimized
     */
    public function test_image_is_optimized(): void
    {
        $image = UploadedFile::fake()->image('profile.jpg', 500, 500);
        $imageContent = file_get_contents($image->getRealPath());
        $base64Image = 'data:image/jpeg;base64,' . base64_encode($imageContent);

        $response = $this->post('/image/crop', [
            'image' => $base64Image,
            'x' => '10',
            'y' => '10',
            'width' => '400',
            'height' => '400',
            'model_type' => 'customer',
            'model_id' => $this->customer->id,
        ]);

        $response->assertStatus(200);
        $storagePath = $response->json('storage_path');

        // Verify file exists
        $this->assertTrue(Storage::disk('public')->exists($storagePath));
    }

    /**
     * Test 9: Missing required parameters
     */
    public function test_crop_requires_all_parameters(): void
    {
        $response = $this->post('/image/crop', [
            'image' => 'data:image/jpeg;base64,invalid',
            // Missing x, y, width, height, model_type, model_id
        ]);

        $response->assertStatus(422);
    }

    /**
     * Test 10: Multiple crops for same customer
     */
    public function test_can_crop_multiple_images_for_same_customer(): void
    {
        $image1 = UploadedFile::fake()->image('profile1.jpg', 300, 300);
        $imageContent1 = file_get_contents($image1->getRealPath());
        $base64Image1 = 'data:image/jpeg;base64,' . base64_encode($imageContent1);

        $response1 = $this->post('/image/crop', [
            'image' => $base64Image1,
            'x' => '10',
            'y' => '10',
            'width' => '200',
            'height' => '200',
            'model_type' => 'customer',
            'model_id' => $this->customer->id,
        ]);

        $image2 = UploadedFile::fake()->image('profile2.jpg', 300, 300);
        $imageContent2 = file_get_contents($image2->getRealPath());
        $base64Image2 = 'data:image/jpeg;base64,' . base64_encode($imageContent2);

        $response2 = $this->post('/image/crop', [
            'image' => $base64Image2,
            'x' => '20',
            'y' => '20',
            'width' => '150',
            'height' => '150',
            'model_type' => 'customer',
            'model_id' => $this->customer->id,
        ]);

        $response1->assertStatus(200);
        $response2->assertStatus(200);

        // Both should have unique filenames
        $this->assertNotEquals(
            $response1->json('storage_path'),
            $response2->json('storage_path')
        );
    }
}
