# Contributing to Lebaladna

First off, thank you for considering contributing to Lebaladna! It's people like you that make Lebaladna such a great tool.

## Code of Conduct

This project and everyone participating in it is governed by our Code of Conduct. By participating, you are expected to uphold this code.

## How Can I Contribute?

### Reporting Bugs

Before creating bug reports, please check the issue list as you might find out that you don't need to create one. When you are creating a bug report, please include as many details as possible:

* **Use a clear and descriptive title**
* **Describe the exact steps which reproduce the problem**
* **Provide specific examples to demonstrate the steps**
* **Describe the behavior you observed after following the steps**
* **Explain which behavior you expected to see instead**
* **Include screenshots and animated GIFs if possible**
* **Include your environment details** (PHP version, MySQL version, OS, etc.)

### Suggesting Enhancements

Enhancement suggestions are tracked as GitHub issues. When creating an enhancement suggestion, please include:

* **Use a clear and descriptive title**
* **Provide a step-by-step description of the suggested enhancement**
* **Provide specific examples to demonstrate the steps**
* **Describe the current behavior and the expected behavior**
* **Explain why this enhancement would be useful**

### Pull Requests

* Follow the PHP styleguides (PSR-12)
* Include appropriate test cases
* Update documentation as needed
* End all files with a newline
* Write meaningful commit messages

## Styleguides

### Git Commit Messages

* Use the present tense ("Add feature" not "Added feature")
* Use the imperative mood ("Move cursor to..." not "Moves cursor to...")
* Limit the first line to 72 characters or less
* Reference issues and pull requests liberally after the first line
* Consider starting the commit message with an applicable emoji:
  * 🎨 `:art:` when improving the format/structure of the code
  * 🐛 `:bug:` when fixing a bug
  * ✨ `:sparkles:` when adding a new feature
  * 📝 `:memo:` when writing docs
  * 🚀 `:rocket:` when improving performance
  * ✅ `:white_check_mark:` when adding tests
  * 🔒 `:lock:` when dealing with security

### PHP Styleguide

All PHP must adhere to [PSR-12](https://www.php-fig.org/psr/psr-12/):

* Use 4 spaces for indentation
* Use meaningful variable and function names
* Add PHPDoc comments for functions and classes
* Keep functions focused and single-purpose
* Use type hints where possible

Example:
```php
/**
 * Create a new survey
 *
 * @param array $data Survey data
 * @return int The created survey ID
 * @throws Exception
 */
public static function create(array $data): int
{
    // Implementation
}
```

### Documentation Styleguide

* Use Markdown for all documentation
* Reference function names with backticks: `myFunction()`
* Reference class names with backticks: `MyClass`
* Use clear and simple language

## Development Setup

1. Fork the repository
2. Clone your fork
3. Create a new branch (`git checkout -b feature/amazing-feature`)
4. Make your changes
5. Commit your changes (`git commit -m 'Add amazing feature'`)
6. Push to the branch (`git push origin feature/amazing-feature`)
7. Open a Pull Request

## Testing

Please test your changes thoroughly before submitting a pull request:

* Test in multiple browsers if UI changes
* Test with different user roles if permission changes
* Test edge cases and error scenarios
* Clear your browser cache when testing

## Additional Notes

### Issue and Pull Request Labels

* `bug` - Something isn't working
* `enhancement` - New feature or request
* `documentation` - Improvements or additions to documentation
* `good first issue` - Good for newcomers
* `help wanted` - Extra attention is needed
* `invalid` - This doesn't seem right
* `question` - Further information is requested
* `wontfix` - This will not be worked on

## Recognition

Contributors will be recognized in:
* README.md contributors section
* Release notes
* Project documentation

Thank you for contributing! 🎉
