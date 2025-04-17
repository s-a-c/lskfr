/** @format */

// Prettier configuration for consistent code formatting
// See: https://prettier.io/docs/en/options.html

export default {
  // Include parentheses around a sole arrow function parameter
  arrowParens: 'always',

  // Print spaces between brackets in object literals
  bracketSpacing: true,

  // Put the > of a multi-line HTML element at the end of the last line
  bracketSameLine: false,

  // Format embedded content
  embeddedLanguageFormatting: 'auto',

  // Maintain existing line endings
  endOfLine: 'lf',

  // HTML whitespace sensitivity
  htmlWhitespaceSensitivity: 'css',

  // Insert pragma at the top of formatted files
  insertPragma: false,

  // Enforce consistent quote style in JSX attributes
  jsxBracketSameLine: false,

  // Use single quotes in JSX
  jsxSingleQuote: true,

  // Override configurations for specific file patterns
  overrides: [
    {
      files: '*.blade.php',
      options: {
        parser: 'html',
        htmlWhitespaceSensitivity: 'ignore',
      },
    },
    {
      files: '*.md',
      options: {
        proseWrap: 'always',
      },
    },
    {
      files: '*.php',
      options: {
        // Disable Prettier for PHP files (handled by Pint)
        parser: 'php',
        phpVersion: '8.2',
        braceStyle: 'psr-2',
      },
    },
    {
      files: ['**/*.yml', '**/*.yaml'],
      options: {
        tabWidth: 2,
      },
    },
  ],

  plugins: [
    'plugin-php',
    'prettier-plugin-blade',
    'prettier-plugin-organize-imports',
    'prettier-plugin-tailwindcss'
  ],

  // Specify the line length that the printer will wrap on
  printWidth: 150,

  // Use prose wrapping for markdown text
  proseWrap: 'preserve',

  // Enforce consistent quote style in object literals
  quoteProps: 'as-needed',

  // Range of lines to format
  rangeStart: 0,
  rangeEnd: Infinity,

  // Require pragma at the top of files to format them
  requirePragma: false,

  // Specify whether to add a semicolon at the end of every statement
  semi: true,

  singleAttributePerLine: true,

  // Use single quotes instead of double quotes
  singleQuote: true,

  // Specify the number of spaces per indentation level
  tabWidth: 2,

  tailwindFunctions: ['clsx', 'cn'],

  // Print trailing commas wherever possible in multi-line
  trailingComma: 'all',

  // Use spaces instead of tabs
  useTabs: false,

  // Vue files script and style tags indentation
  vueIndentScriptAndStyle: false,
};
