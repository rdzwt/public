export default {
	"sources/**/*.js": [
		"eslint -c config/config.eslint.js --fix",
		"git add"
	],
	"sources/**/*.scss": [
		"stylelint -c config/config.stylelint.js --fix",
		"git add"
	],
	// Temporarily disabled PHPCS
	// "*.php": [
	//   "phpcs",
	//   "git add"
	// ]
}