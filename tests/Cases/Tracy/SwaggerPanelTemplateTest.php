<?php declare(strict_types = 1);

namespace Tests\Cases\Tracy;

use Contributte\OpenApi\Tracy\SwaggerPanel;
use Tester\Assert;
use Tester\TestCase;

require_once __DIR__ . '/../../bootstrap.php';

class SwaggerPanelTemplateTest extends TestCase
{

	public function testMountsIntoCurrentPanel(): void
	{
		$html = $this->renderPanel();

		Assert::contains('<div id="swagger-ui-tracy"></div>', $html);
		Assert::contains('domNode: window.Tracy.currentPanel.querySelector("#swagger-ui-tracy")', $html);
	}

	public function testDoesNotChangeHostPage(): void
	{
		$html = $this->renderPanel();

		Assert::contains('components: {DarkModeToggle: () => null}', $html);
		// The component has to exist in the bundled Swagger UI, otherwise it is not replaced
		Assert::contains('getComponent', $html);
		Assert::match('~\("DarkModeToggle"\)~', $html);
	}

	/**
	 * Inline styles are blocked by Content Security Policy, Tracy adds nonce only to elements
	 */
	public function testHasNoInlineStyles(): void
	{
		Assert::notContains(' style="', (new SwaggerPanel())->getTab());
		Assert::notContains(' style="', (string) preg_replace('~<(script|style)>.*?</\1>~s', '', $this->renderPanel()));
	}

	private function renderPanel(): string
	{
		$panel = new SwaggerPanel();
		$panel->setSpec(['openapi' => '3.0.2', 'info' => ['title' => 'API', 'version' => '1'], 'paths' => []]);

		return $panel->getPanel();
	}

}

(new SwaggerPanelTemplateTest())->run();
