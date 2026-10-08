module.exports = {
  env: {
    browser: true,
    es2021: true,
  },
  extends: [
    '.eslintrc-auto-import.json',
    'plugin:import/recommended',
    'plugin:promise/recommended',
    'plugin:sonarjs/recommended',
    'plugin:case-police/recommended',
    'plugin:regexp/recommended',

    // 'plugin:unicorn/recommended',
  ],
  parser: 'vue-eslint-parser',
  parserOptions: {
    ecmaVersion: 13,
    sourceType: 'module',
  },
  plugins: ['vue', 'regex', 'regexp'],
  ignorePatterns: ['src/plugins/iconify/*.js', 'node_modules', 'dist', '*.d.ts', 'vendor', '*.json'],
  rules: {
    'sonarjs/no-collapsible-if': 'off',
    'promise/no-nesting': 'off'
    'promise/catch-or-return': 'off',
    'promise/always-return': 'off',

    'no-console': process.env.NODE_ENV === 'production' ? 'warn' : 'off',
    'no-debugger': process.env.NODE_ENV === 'production' ? 'warn' : 'off',

    // Longgar
    camelcase: 'off',
    indent: 'off',
    'newline-before-return': 'off',
    'lines-around-comment': 'off',
    'padding-line-between-statements': 'off',
    'array-element-newline': 'off',
    'array-bracket-newline': 'off',
    semi: 'off',
    'arrow-parens': 'off',

    // Import rules more loose
    'import/newline-after-import': 'off',
    'import/extensions': 'off',
    'import/no-unresolved': 'off',
    'no-restricted-imports': 'off',

    // Vue rules longgar
    'vue/singleline-html-element-content-newline': 'off',
    'vue/max-attributes-per-line': 'off',
    'vue/multi-word-component-names': 'off',
    'vue/first-attribute-linebreak': 'off',
    'vue/block-tag-newline': 'off',
    'vue/component-api-style': 'off',
    'vue/html-comment-content-newline': 'off',
    'vue/html-comment-content-spacing': 'off',
    'vue/html-comment-indent': 'off',
    'vue/match-component-file-name': 'off',
    'vue/no-child-content': 'off',
    'vue/no-multiple-objects-in-class': 'off',
    'vue/no-useless-mustaches': 'off',
    'vue/no-useless-v-bind': 'off',
    'vue/padding-line-between-blocks': 'off',
    'vue/prefer-separate-static-class': 'off',
    'vue/prefer-true-attribute-shorthand': 'off',
    'vue/v-on-function-call': 'off',
    'vue/html-self-closing': 'off',


    // Hilangkan larangan Tailwind ml-2, mt-2, mr-2 dll
    'vue/no-restricted-class': 'off',

    // Lain-lain
    'vue/no-irregular-whitespace': 'off',
    'vue/template-curly-spacing': 'off',
    'sonarjs/no-duplicate-string': 'off',
    'sonarjs/no-nested-template-literals': 'off',
    "sonarjs/cognitive-complexity": "off",
    'case-police/switch-case-colon-spacing': 'off',
    'vue/attributes-order': 'off',
    
    'regex/invalid': 'off',
  },

  settings: {
    'import/resolver': {
      node: true,
      typescript: { project: './jsconfig.json' },

      alias: {
        map: [
          ['@', './src'],
          ['@core', './src/@core'],
          ['@layouts', './src/@layouts'],
          ['@images', './src/assets/images'],
          ['@styles', './src/assets/styles'],
        ],
        extensions: ['.js', '.jsx', '.ts', '.tsx', '.vue'],
      },
    },
  },
}
