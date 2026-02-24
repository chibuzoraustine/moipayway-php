# Changelog

All notable changes to this project will be documented in this file.

## [1.0.0] - 2026-02-24

### Added
- Initial release of the MoiPayWay PHP SDK
- Complete API coverage (150+ endpoints across 33 services)
- Authentication flow with auto-token management
- Runtime configuration setters (secretKey, publicKey, baseUrl)
- HTTP client with exponential backoff retry + jitter
- Typed error hierarchy (AuthenticationError, ValidationError, RateLimitError, ServerError, NetworkError, etc.)
- Webhook HMAC-SHA512 signature verification
- Card detail RSA encryption utility
- Generator-based auto-pagination helper
- Lazy service initialization for optimal performance
- Logging hooks via LoggerInterface
- Sensitive field redaction in logs
