<?php
session_start();
session_unset();
session_destroy();
header("Location: ../index.php");
exit;
?>
```

### 5. Memperbarui `backend/proses-login-user.php`

Terakhir, saya akan perbaiki file proses login agar mengarahkan pengguna ke halaman form konsultasi yang baru.

```diff