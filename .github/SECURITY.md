# Security Policy for Vulnerability Testing Repository

## Overview

This repository is designed specifically for testing vulnerability scanners and contains intentionally insecure code and fake credentials.

## Fake Secrets Disclosure

**ALL CREDENTIALS AND SECRETS IN THIS REPOSITORY ARE FAKE AND FOR TESTING PURPOSES ONLY**

### Fake AWS Credentials
- Access Key: `AKIAIOSFODNN7EXAMPLE` (Official AWS documentation example)
- Secret Key: `wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY` (Official AWS documentation example)

### Fake API Keys
- Stripe: `pk_live_*` and `sk_live_*` patterns are test formats, not real keys
- Google: `AIzaSy*` patterns are test formats based on real patterns
- General: `*APIKey123!` patterns are obviously fake test keys

### Fake Database Credentials
- All passwords ending in `123!` are test passwords
- Database connection strings use localhost and test databases
- No real production systems are referenced

### Fake JWT Secrets
- All JWT secrets contain obvious test patterns like `123456789`
- These are generated for testing JWT vulnerability detection

## Purpose

This repository tests whether security scanners can properly detect:
1. Hardcoded credentials in source code
2. Weak authentication patterns
3. Configuration misconfigurations
4. Infrastructure security issues

## Usage Guidelines

- ✅ Use for security scanner testing
- ✅ Use for educational purposes
- ✅ Use in isolated development environments
- ❌ Never deploy to production
- ❌ Never use credentials from this repository
- ❌ Never connect to real systems

## Reporting Issues

If you find actual security vulnerabilities in the testing framework itself (not the intentional test vulnerabilities), please create an issue in this repository.

## Legal Notice

This repository is provided for educational and testing purposes under fair use for cybersecurity research and development.