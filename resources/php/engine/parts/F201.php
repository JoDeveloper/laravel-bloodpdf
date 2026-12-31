<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F201 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l11 = 0;
do {
$t0 = __loadI32($l1 + 3256);
$l11 = $t0;
$t1 = ($l11 <= 127);
if ($t1) { break 1; }
F143::run($l0, 5, 0);
return;
} while (false);
__storeI32($l1 + 3256, ($l11 + 1) & 0xFFFFFFFF);
F1307::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10);
do {
$t2 = __loadI32($l1 + 3256);
$l0 = $t2;
$l9 = ($l0 + 4294967295) & 0xFFFFFFFF;
$t3 = ($l9 > $l0);
if ($t3) { break 1; }
__storeI32($l1 + 3256, $l9);
return;
} while (false);
F38::run(1329017034, 32);
throw new \RuntimeException('wasm trap: unreachable');
}
}
