<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F169 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = (($l1 & 1) === 0);
if ($t0) { break 1; }
F48::run(856263167, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, $l0, $l1, 240);
F73::run(($l0 + 72) & 0xFFFFFFFF);
}
}
