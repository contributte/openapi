<?php declare(strict_types = 1);

namespace Tests\Cases\Tracy;

use Contributte\OpenApi\Tracy\SwaggerPanel;
use Tester\Assert;
use Tester\TestCase;

require_once __DIR__ . '/../../bootstrap.php';

class SwaggerPanelTest extends TestCase
{

	public function testTitlesAndSpecAreEscaped(): void
	{
		$panel = new SwaggerPanel();
		$panel->setTitle('<b>API</b>');
		$panel->setSpec([
			'openapi' => '3.0.2',
			'info' => ['title' => '<i>Title</i>', 'version' => '1'],
			'paths' => ['/x' => ['get' => ['description' => 'Text with </script> tag']]],
		]);

		Assert::contains(' &lt;b&gt;API&lt;/b&gt; ', $panel->getTab());

		$html = $panel->getPanel();
		Assert::contains('<h1>&lt;i&gt;Title&lt;/i&gt;</h1>', $html);
		Assert::notContains('Text with </script>', $html);
		Assert::contains('Text with \\u003C/script\\u003E tag', $html);
	}

	public function testOptionsAreEscaped(): void
	{
		$panel = new SwaggerPanel();
		$panel->setUrl('/openapi.json?</script>');
		$panel->setExpansion('full</script>');
		$panel->setFilter('users</script>');

		$html = $panel->getPanel();
		Assert::contains('\\u003C/script\\u003E",', $html);
		Assert::contains('docExpansion: "full\\u003C/script\\u003E"', $html);
		Assert::contains('filter: "users\\u003C/script\\u003E"', $html);
		Assert::notContains('?</script>', $html);
		Assert::notContains('spec: ', $html);
	}

	public function testSpecWithoutTitle(): void
	{
		Assert::contains('<h1></h1>', (new SwaggerPanel())->getPanel());
	}

	public function testSpecialCharacters(): void
	{
		$panel = new SwaggerPanel();
		$panel->setTitle("a\xFFb\"'&amp;");
		$panel->setSpecCallback(static fn (): array => [
			'info' => ['title' => '<i>Callback</i>'],
			'description' => "<!-- <script> & '\u{2028}",
		]);

		Assert::contains(" a\u{FFFD}b&quot;&#039;&amp;amp; </span>", $panel->getTab());

		$html = $panel->getPanel();
		Assert::contains('<h1>&lt;i&gt;Callback&lt;/i&gt;</h1>', $html);
		Assert::contains('"\\u003C!-- \\u003Cscript\\u003E \\u0026 \\u0027\\u2028"', $html);
	}

	public function testTitleWithInvalidUtf8(): void
	{
		$panel = new SwaggerPanel();
		$panel->setUrl('/openapi.json');
		$panel->setSpec(['info' => ['title' => "Caf\xE9 'API'"]]);

		Assert::contains("<h1>Caf\u{FFFD} &#039;API&#039;</h1>", $panel->getPanel());
	}

}

(new SwaggerPanelTest())->run();
