<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F365 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI64($l1 + 264);
$t1 = !__ltu64($l2, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 256);
__copy($__bloodpdfEngineM, $l0, ($t2 + (__mul32($l2, 2936))) & 0xFFFFFFFF, 2936);
F167::run($l0);
return;
} while (false);
F181::run($l0);
}
}
