<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1202 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if ((((namespace\__loadI64($l0 + 1712)) === 0))) { goto B10; }
F881::run(($l2 + 8) & 0xFFFFFFFF, $l0, $l1);
$l3 = (namespace\__loadI64($l2 + 8));
if (((($l3 & 255) !== 1))) { goto B10; }
$l3 = (($l3 >> 32) & 4294967295);
$t4 = namespace\__loadI64($l0 + 736);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B9; }
$l1 = ((namespace\__loadI32($l0 + 728)) + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1 + 3086)) === 0))) { goto B10; }
if ((((namespace\__loadI328U($l1 + 3035)) === 20))) { goto B10; }
if ((((namespace\__loadI64($l1 + 2392)) !== 0))) { goto B31; }
if ((((namespace\__loadI64($l1 + 2440)) !== 0))) { goto B31; }
if ((((namespace\__loadI64($l1 + 2416)) === 0))) { goto B10; }
B31:
$l4 = ($l1 + 2384) & 0xFFFFFFFF;
namespace\__storeI64($l2 + 88, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l2 + 80, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l2 + 72, (namespace\__loadI64($l4)));
F1379::run(($l2 + 72) & 0xFFFFFFFF);
namespace\__storeI64($l2 + 64, (namespace\__loadI64($l1 + 2448)));
namespace\__storeI64($l2 + 56, (namespace\__loadI64($l1 + 2440)));
namespace\__storeI64($l2 + 48, (namespace\__loadI64($l1 + 2432)));
F1379::run(($l2 + 48) & 0xFFFFFFFF);
namespace\__storeI64($l2 + 40, (namespace\__loadI64($l1 + 2424)));
namespace\__storeI64($l2 + 32, (namespace\__loadI64($l1 + 2416)));
namespace\__storeI64($l2 + 24, (namespace\__loadI64($l1 + 2408)));
F1379::run(($l2 + 24) & 0xFFFFFFFF);
$l1 = (namespace\__loadI32($l2 + 72));
$l3 = (namespace\__loadI64($l2 + 80));
$l4 = (namespace\__loadI32($l2 + 48));
$l5 = (namespace\__loadI64($l2 + 56));
$l6 = (namespace\__loadI32($l2 + 24));
$l7 = (namespace\__loadI64($l2 + 32));
$t32 = namespace\__loadI32($l0 + 4628);
F940::run($l0, (($l3 === 0)) ? 1299392 : $l1, $l3, (($l5 === 0)) ? 1299392 : $l4, $l5, (($l7 === 0)) ? 1299392 : $l6, $l7, $t32);
$t33 = namespace\__loadI64($l2 + 40);
F1105::run($l6, $l7, $t33);
$t34 = namespace\__loadI64($l2 + 64);
F1105::run($l4, $l5, $t34);
$t35 = namespace\__loadI64($l2 + 88);
F1105::run($l1, $l3, $t35);
B10:
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
return;
B9:
namespace\f48(977780012, 13);
namespace\__trap();
}
}
