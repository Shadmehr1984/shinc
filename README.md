# Shinc

A simple PHP command-line tool for text encryption and decryption.

## Requirements

- PHP
- Composer

## Installation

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

```bash
php index.php -op 'enc' -key 'yourkey' -text 'your text here'
```

### Encryption

```bash
php index.php -op 'enc' -key 'secret' -text 'Hello World!'
```

### Decryption

```bash
php index.php -op 'dec' -key 'secret' -text 'encrypted_text'
```

## Arguments

| Argument | Description |
|---|---|
| `-op` | Operation: `enc` or `dec` |
| `-key` | Encryption/decryption key |
| `-text` | Text to encrypt or decrypt |

## Rules

- The operation must be `enc` or `dec`.
- The key length must be between 3 and 30 characters.
- The key must be shorter than the input text.
- Use single quotes around the key and text to preserve spaces and special characters.

## Help

Display usage instructions:

```bash
php index.php -help
```

## License

This project is licensed under the MIT License.
