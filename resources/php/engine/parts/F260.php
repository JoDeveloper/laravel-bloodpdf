<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F260 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = (($l1 & 1) === 0);
if ($t0) { break 1; }
F41::run(2069976579, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, $l0, $l1, 240);
F179::run(($l0 + 72) & 0xFFFFFFFF);
}
}
