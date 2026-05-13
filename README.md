# AI Thumbnail Face Swap (CodeIgniter 4)

## Setup
1. `composer install`
2. Copy `.env.example` to `.env` and set `GEMINI_API_KEY`.
3. Run migrations: `php spark migrate`
4. Start: `php spark serve`

## Folder Structure
- `app/Controllers/FaceSwapController.php` - UI + generation endpoints
- `app/Services/GeminiImageService.php` - Gemini API integration and prompt engineering
- `app/Models/GenerationLogModel.php` - generation logs
- `app/Database/Migrations/*CreateGenerationLogs.php` - logs table
- `app/Views/faceswap/*` - Bootstrap frontend
- `public/assets/js/app.js` - AJAX upload + loading state + preview
- `public/assets/css/app.css` - upload styling

## .env Example
Use `.env.example`, then add:

`GEMINI_API_KEY=your_api_key_here`

## Troubleshooting
- **AI generation timed out. Please try again.**: Retry; large images can exceed timeout.
- **Please upload a clearer portrait image.**: Use a single, well-lit frontal face image.
- **Gemini API failed**: Verify key, model access, and billing.
