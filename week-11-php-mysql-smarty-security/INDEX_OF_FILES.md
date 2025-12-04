# Index of Files - Week 11 Secure Gallery

Complete guide to all files in this project.

---

## 📚 DOCUMENTATION (START HERE!)

| File | Purpose | Priority |
|------|---------|----------|
| [README.md](README.md) | Main project documentation | ⭐⭐⭐ |
| [QUICKSTART.md](QUICKSTART.md) | 5-minute setup guide | ⭐⭐⭐ |
| [SECURITY_IMPROVEMENTS.md](SECURITY_IMPROVEMENTS.md) | Detailed security analysis | ⭐⭐⭐ |
| [COMPARISON.md](COMPARISON.md) | Week 9 vs 10 vs 11 comparison | ⭐⭐ |
| THIS FILE | Index of all files | ⭐ |

---

## 🔧 CONFIGURATION FILES

| File | Purpose | Notes |
|------|---------|-------|
| `composer.json` | PHP dependencies (Smarty, dotenv) | Required |
| `.env.example` | Environment config template | Copy to `.env` |
| `.env` | Actual credentials (NOT in Git!) | Create from example |
| `.gitignore` | Git exclusions | Protects .env |
| `database.sql` | MySQL schema + sample data | Import first! |
| `bootstrap.php` | App initialization | Loaded by all pages |

---

## 💻 MAIN APPLICATION FILES

### Entry Points
| File | Purpose | Auth Required |
|------|---------|---------------|
| `login_forma.php` | Login form | ❌ No |
| `check_login.php` | Login processing | ❌ No |
| `logout.php` | Logout processing | ✅ Yes |
| `index.php` | Main gallery + upload | ✅ Yes |

### Key Points to Study:
- `login_forma.php`: CSRF token generation
- `check_login.php`: CSRF validation + Auth::login()
- `index.php`: File upload + gallery display

---

## 🏗️ SOURCE CODE (src/)

### Authentication (src/Auth/)
| File | Class | Purpose |
|------|-------|---------|
| `Auth.php` | `App\Auth\Auth` | Login, logout, session management |

**Key Methods:**
- `login()`: Verify password with bcrypt
- `logout()`: Destroy session securely
- `isLoggedIn()`: Check auth + timeout
- `requireAuth()`: Redirect if not logged in

### Database (src/Database/)
| File | Class | Purpose |
|------|-------|---------|
| `Connection.php` | `App\Database\Connection` | Singleton PDO connection |

**Key Methods:**
- `getInstance()`: Get singleton instance
- `query()`: Execute prepared statement
- `beginTransaction()`: Start transaction

**Pattern:** Singleton (one connection per request)

### File Upload (src/FileUpload/)
| File | Class | Purpose |
|------|-------|---------|
| `ImageUpload.php` | `App\FileUpload\ImageUpload` | Secure file upload |

**Key Methods:**
- `upload()`: Main upload method (7 validation layers!)
- `validateImageContent()`: Real content check
- `generateSafeFilename()`: Random filename

**Security Layers:**
1. Upload error check
2. File size validation
3. Extension whitelist
4. Real content check (getimagesize)
5. MIME type verification
6. Generated filename (no user input!)
7. Proper permissions (0644)

### Security (src/Security/)
| File | Class | Purpose |
|------|-------|---------|
| `CSRF.php` | `App\Security\CSRF` | CSRF token generation + validation |

**Key Methods:**
- `generateToken()`: Create secure token
- `validateToken()`: Timing-safe validation
- `getTokenField()`: HTML input helper

---

## 🎨 TEMPLATES (templates/)

| File | Purpose | Variables |
|------|---------|-----------|
| `index.tpl` | Main gallery page | `$username`, `$images`, `$csrf_token`, `$message` |

**Important:**
- All variables are auto-escaped: `{$var\|escape:'html'}`
- CSRF token is required: `<input name="csrf_token" value="{$csrf_token}">`

---

## 📁 DIRECTORIES

| Directory | Purpose | Permissions |
|-----------|---------|-------------|
| `pics/` | Uploaded images | 0755 (writable) |
| `cache/` | Smarty cache | 0755 (writable) |
| `templates_c/` | Compiled templates | 0755 (writable) |
| `logs/` | Application logs | 0755 (writable) |
| `vendor/` | Composer dependencies | 0755 (auto-created) |

**Note:** `.gitkeep` files keep empty directories in Git

---

## 🎓 LEARNING PATH FOR STUDENTS

### Beginner (Start Here)
1. Read [README.md](README.md)
2. Follow [QUICKSTART.md](QUICKSTART.md)
3. Study `bootstrap.php` - see how app initializes
4. Study `login_forma.php` - simple form with CSRF
5. Study `index.tpl` - Smarty template basics

### Intermediate
6. Study `src/Auth/Auth.php` - authentication logic
7. Study `src/Security/CSRF.php` - CSRF protection
8. Study `check_login.php` - request processing
9. Study `src/FileUpload/ImageUpload.php` - file validation
10. Read [COMPARISON.md](COMPARISON.md) - see evolution

### Advanced
11. Read [SECURITY_IMPROVEMENTS.md](SECURITY_IMPROVEMENTS.md) - deep dive
12. Study `src/Database/Connection.php` - Singleton pattern
13. Compare with Week 9/10 code - spot all improvements
14. Try homework exercises
15. Implement additional features

---

## 🔍 FINDING SPECIFIC TOPICS

### Want to learn about...

**Password hashing?**
→ `src/Auth/Auth.php` lines 29-42 (login method)

**SQL Injection protection?**
→ `src/Database/Connection.php` lines 95-108 (query method)

**CSRF protection?**
→ `src/Security/CSRF.php` (entire file)

**File upload security?**
→ `src/FileUpload/ImageUpload.php` lines 34-80 (upload method)

**XSS protection?**
→ `templates/index.tpl` (all `|escape:'html'` filters)

**Session security?**
→ `src/Auth/Auth.php` lines 45-58 (setSession method)
→ `bootstrap.php` lines 21-29 (session config)

**Error handling?**
→ `src/Database/Connection.php` lines 104-107

---

## 🧪 TESTING EACH SECURITY FEATURE

### Test CSRF Protection
**Files involved:**
- `login_forma.php` - generates token
- `check_login.php` - validates token
- `src/Security/CSRF.php` - token logic

**How to test:**
```bash
curl -X POST http://localhost/.../check_login.php \
  -d "user=admin&pass=admin123"
# Should redirect with err=3
```

### Test File Upload
**Files involved:**
- `index.php` - upload processing
- `src/FileUpload/ImageUpload.php` - validation
- `templates/index.tpl` - upload form

**How to test:**
1. Create `test.php.jpg` with PHP code
2. Try to upload
3. Should fail with "Not a valid image"

### Test XSS Protection
**Files involved:**
- `templates/index.tpl` - output with escaping
- `index.php` - assigns variables to Smarty

**How to test:**
1. Upload file named: `test.jpg' onerror='alert(1)`
2. View gallery
3. Filename should be escaped in HTML

---

## 📊 FILE STATISTICS

| Category | Count | Total Lines |
|----------|-------|-------------|
| PHP Files | 8 | ~900 |
| Classes | 4 | ~650 |
| Templates | 1 | ~50 |
| Documentation | 5 | ~1500 |
| Config Files | 4 | ~150 |

**Code Quality:**
- PSR-4 autoloading: ✅
- Namespaces: ✅
- Type hints: ✅
- Documentation: ✅
- No code duplication: ✅

---

## 🚀 NEXT STEPS

After mastering this codebase:

1. **Read the docs in order:**
   - QUICKSTART.md (setup)
   - README.md (overview)
   - COMPARISON.md (evolution)
   - SECURITY_IMPROVEMENTS.md (deep dive)

2. **Study the code in order:**
   - bootstrap.php (init)
   - src/Database/Connection.php (singleton)
   - src/Auth/Auth.php (authentication)
   - src/Security/CSRF.php (CSRF)
   - src/FileUpload/ImageUpload.php (upload)

3. **Try modifications:**
   - Add email field to users
   - Implement image deletion
   - Add rate limiting
   - Create admin panel

4. **Build your own project:**
   - Use this as a template
   - Add your features
   - Keep the security practices!

---

## ❓ QUICK REFERENCE

### "Where do I start?"
→ [QUICKSTART.md](QUICKSTART.md)

### "How is this different from Week 9?"
→ [COMPARISON.md](COMPARISON.md)

### "What security features are implemented?"
→ [SECURITY_IMPROVEMENTS.md](SECURITY_IMPROVEMENTS.md)

### "How do I add a new feature?"
1. Create a class in `src/`
2. Use PSR-4 autoloading
3. Follow existing patterns
4. Add tests (bonus!)

### "Where is the password hashing?"
→ `src/Auth/Auth.php` line 38: `password_verify()`

### "Where is SQL injection protection?"
→ `src/Database/Connection.php` line 97: `$stmt->execute()`

### "Where is CSRF protection?"
→ `src/Security/CSRF.php` (entire file)

---

**Happy Learning! 📚**

If you understand all files in this project, you're ready for production PHP development!
