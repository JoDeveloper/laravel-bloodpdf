<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1148 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l3 === 0))) { goto B12; }
if ((((namespace\__loadF64($l1 + 24)) <= (0.0)))) { goto B12; }
$l5 = (F148::run($l1, ($l0 + 3080) & 0xFFFFFFFF));
$l6 = (namespace\__loadI64($l0 + 3096));
$l7 = (namespace\__loadI64($l0 + 3088));
$l8 = (namespace\__loadI32($l0 + 3080));
$l9 = (namespace\__loadF64($l1 + 24));
$l10 = (namespace\__loadF64($l1 + 8));
$l1 = namespace\__mul32((($l5 & 0xFFFFFFFF)), 696);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B12; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 8) & 0xFFFFFFFF, $l2, 80);
namespace\__storeF64($l4 + 32, $l9);
namespace\__storeF64($l4 + 16, $l10);
if ((!(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B11; }
if ((($l6 !== 0))) { goto B40; }
namespace\__store24($l4 + 88, 0, $l7, $l8);
namespace\f149(($l4 + 88) & 0xFFFFFFFF, $l7, $l7, 1267074465);
$l8 = (namespace\__loadI32($l4 + 88));
$l7 = (namespace\__loadI64($l4 + 96));
$l6 = (namespace\__loadI64($l4 + 104));
namespace\__store24($l0 + 3080, $l6, $l7, $l8);
B40:
F811::run(((($l8 + $l1) & 0xFFFFFFFF) + 504) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 80) & 0xFFFFFFFF;
continue 1;
}
B12:
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
return;
B11:
namespace\f48(633537232, 47);
namespace\__trap();
}
}
