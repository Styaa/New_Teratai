<#
  Kirim perubahan dari branch development ke branch teratai_baru (repo lama) dalam satu perintah.
  Server TIDAK disentuh: pull di server dilakukan sendiri.

  Pakai (dari folder proyek):
      npm run kirim

  Yang dilakukan:
    1. Memastikan tidak ada perubahan yang belum di-commit
       (perubahan otomatis pada composer.lock / package-lock.json dikembalikan sendiri)
    2. development: pull lalu push ke repo Anda (origin)
    3. Menggabungkan development ke teratai_baru, lalu push ke repo lama (remote "lama")
    4. Kembali ke branch development
#>
param(
    [string]$RepoLama = 'https://github.com/xwhiteray/terataiwebclient.git'
)

$ErrorActionPreference = 'Stop'
Set-Location (Split-Path $PSScriptRoot -Parent)

function Langkah($teks) { Write-Host "`n==> $teks" -ForegroundColor Cyan }
function JalankanGit {
    # Catatan: jangan beri nama fungsi "Git" — PowerShell tidak membedakan huruf besar/kecil,
    # sehingga fungsi itu akan memanggil dirinya sendiri, bukan program git.
    & git @args
    if ($LASTEXITCODE -ne 0) { throw "Perintah gagal: git $($args -join ' ')" }
}
function CobaGit {
    # Untuk pengecekan: kembalikan $true bila perintah git berhasil, tanpa menampilkan error
    & git @args *> $null
    return ($LASTEXITCODE -eq 0)
}

$branchAwal = (& git branch --show-current).Trim()

try {
    # 1. Pastikan bersih -------------------------------------------------------
    Langkah 'Memeriksa perubahan yang belum di-commit'
    $berubah = @(& git status --porcelain | Where-Object { $_ -ne '' })
    $kunci = @($berubah | Where-Object { $_ -match '(composer\.lock|package-lock\.json)$' -and $_ -match '^ M' })
    if ($kunci.Count -gt 0 -and $kunci.Count -eq $berubah.Count) {
        Write-Host 'Hanya composer.lock / package-lock.json yang berubah otomatis; dikembalikan ke versi Git.'
        JalankanGit restore composer.lock package-lock.json
        $berubah = @()
    }
    if ($berubah.Count -gt 0) {
        Write-Host ($berubah -join "`n")
        throw 'Masih ada perubahan yang belum di-commit. Commit dulu (git add + git commit), lalu jalankan lagi.'
    }

    # 2. development -----------------------------------------------------------
    Langkah 'Memperbarui branch development'
    JalankanGit checkout development
    JalankanGit pull --no-edit origin development
    JalankanGit push origin development

    # 3. development -> teratai_baru -------------------------------------------
    Langkah 'Menggabungkan development ke teratai_baru'
    if (-not (CobaGit remote get-url lama)) { JalankanGit remote add lama $RepoLama }
    JalankanGit fetch lama
    if (CobaGit show-ref --verify --quiet refs/heads/teratai_baru) {
        JalankanGit checkout teratai_baru
        JalankanGit pull --no-edit lama teratai_baru
    } else {
        JalankanGit checkout -b teratai_baru lama/teratai_baru
    }
    & git merge --no-edit development
    if ($LASTEXITCODE -ne 0) {
        & git merge --abort *> $null
        throw 'Merge development ke teratai_baru bentrok (conflict). Tidak ada yang di-push. Kirimkan hasil "git status" untuk dibantu.'
    }
    JalankanGit push lama teratai_baru
    JalankanGit checkout development

    Write-Host "`nSelesai. teratai_baru sudah di-push ke repo lama." -ForegroundColor Green
    Write-Host 'Langkah berikutnya di server: git pull origin teratai_baru (lalu composer install & cache bila perlu).'
}
catch {
    Write-Host "`nGAGAL: $($_.Exception.Message)" -ForegroundColor Red
    exit 1
}
finally {
    # Selalu kembali ke branch awal, apa pun yang terjadi
    $sekarang = (& git branch --show-current).Trim()
    if ($branchAwal -and $sekarang -ne $branchAwal) { & git checkout $branchAwal *> $null }
}
