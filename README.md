# Shinc

Shinc is a simple PHP command-line tool for text encryption and decryption.

## Requirements

- PHP CLI
- Composer (only required when installing from source)

## Installation

There are two ways to use Shinc.

### Option 1: Download the latest release (recommended)

You can download the ready-to-use PHAR file from the GitHub Releases page.

**Current release:** `v 1.0`  
**Release tag:** `production`

**Download:** [shinc.phar](https://github.com/Shadmehr1984/shinc/releases/download/production/shinc.phar)

After downloading, open your terminal in the directory containing the file and run:

```bash
php shinc.phar -help
```

You can also download it directly from the terminal:

```bash
curl -L -o shinc.phar https://github.com/Shadmehr1984/shinc/releases/download/production/shinc.phar
```

### Option 2: Install from source

Clone the repository:

```bash
git clone https://github.com/Shadmehr1984/shinc.git
cd shinc
```

Install dependencies and generate the autoloader:

```bash
composer install
```

## Usage

The general command format when using the PHAR release is:

```bash
php shinc.phar -op 'enc' -key 'yourkey' -text 'your text here'
```

If you installed from source, replace `shinc.phar` with `index.php`:

```bash
php index.php -op 'enc' -key 'yourkey' -text 'your text here'
```

### Encryption

To encrypt text, use the `enc` operation:

```bash
php shinc.phar -op 'enc' -key 'secret' -text 'Hello World!'
```

### Decryption

To decrypt text, use the `dec` operation with the same key:

```bash
php shinc.phar -op 'dec' -key 'secret' -text 'encrypted_text'
```

Replace `encrypted_text` with the exact output produced by the encryption command.

## Arguments

| Argument | Description |
|---|---|
| `-op` | Operation: `enc` or `dec` |
| `-key` | Encryption/decryption key |
| `-text` | Text to encrypt or decrypt |

## Rules

- The operation must be either `enc` or `dec`.
- The key length must be between 3 and 30 characters.
- The key must be shorter than the input text.
- Use single quotes around the key and text to preserve spaces and special characters.

## Help

To display usage instructions:

```bash
php shinc.phar -help
```

When running from source:

```bash
php index.php -help
```

## Security Notice

Shinc uses a custom encryption algorithm. It has not been established as a secure, standard cryptographic algorithm, so do not use it to protect sensitive or confidential data.

## License

This project is licensed under the MIT License.
