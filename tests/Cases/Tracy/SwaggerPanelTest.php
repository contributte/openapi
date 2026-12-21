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

}

(new SwaggerPanelTest())->run();
