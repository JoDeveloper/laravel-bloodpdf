<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1352 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI32($l0 + 4924));
$l5 = (namespace\__loadI64((($l1 + 2416) & 0xFFFFFFFF)));
$l6 = (namespace\__loadI64((($l1 + 2464) & 0xFFFFFFFF)));
if (((($l5 | $l6) !== 0))) { goto B10; }
$l6 = 0;
if ((((namespace\__loadI64((($l1 + 2440) & 0xFFFFFFFF))) === 0))) { goto B9; }
B10:
$t6 = namespace\__loadI32($l1 + 2408);
$t7 = namespace\__loadI32($l1 + 2456);
$t8 = namespace\__loadI32($l1 + 2432);
$l7 = (namespace\__loadI64($l1 + 2440));
F974::run($l0, (($l5 === 0)) ? 1299584 : $t6, $l5, (($l6 === 0)) ? 1299584 : $t7, $l6, (($l7 === 0)) ? 1299584 : $t8, $l7, $l4);
B9:
$l1 = ($l4 + 1) & 0xFFFFFFFF;
if ((($l1 === 0))) { goto B30; }
namespace\__storeI32($l0 + 4924, $l1);
if ((((namespace\__loadI64($l0 + 1584)) === 0))) { goto B35; }
F916::run(($l3 + 8) & 0xFFFFFFFF, $l0, $l2);
$l6 = (namespace\__loadI64($l3 + 8));
if (((($l6 & 255) !== 1))) { goto B35; }
$l6 = (($l6 >> 32) & 4294967295);
$t15 = namespace\__loadI64($l0 + 736);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN)))) { goto B29; }
$l2 = ((namespace\__loadI32($l0 + 728)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 3152))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l2 + 3110)) === 0))) { goto B35; }
if ((((namespace\__loadI328U($l2 + 3059)) === 20))) { goto B35; }
if ((((namespace\__loadI64((($l2 + 2416) & 0xFFFFFFFF))) !== 0))) { goto B56; }
if ((((namespace\__loadI64((($l2 + 2464) & 0xFFFFFFFF))) !== 0))) { goto B56; }
if ((((namespace\__loadI64((($l2 + 2440) & 0xFFFFFFFF))) === 0))) { goto B35; }
B56:
$l8 = ($l2 + 2408) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 88, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l3 + 80, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l3 + 72, (namespace\__loadI64($l8)));
F1376::run(($l3 + 72) & 0xFFFFFFFF);
namespace\__storeI64($l3 + 64, (namespace\__loadI64($l2 + 2472)));
namespace\__storeI64($l3 + 56, (namespace\__loadI64($l2 + 2464)));
namespace\__storeI64($l3 + 48, (namespace\__loadI64($l2 + 2456)));
F1376::run(($l3 + 48) & 0xFFFFFFFF);
namespace\__storeI64($l3 + 40, (namespace\__loadI64($l2 + 2448)));
namespace\__storeI64($l3 + 32, (namespace\__loadI64($l2 + 2440)));
namespace\__storeI64($l3 + 24, (namespace\__loadI64($l2 + 2432)));
F1376::run(($l3 + 24) & 0xFFFFFFFF);
$l2 = (namespace\__loadI32($l3 + 72));
$l6 = (namespace\__loadI64($l3 + 80));
$l8 = (namespace\__loadI32($l3 + 48));
$l5 = (namespace\__loadI64($l3 + 56));
$l9 = (namespace\__loadI32($l3 + 24));
$l7 = (namespace\__loadI64($l3 + 32));
F974::run($l0, (($l6 === 0)) ? 1299584 : $l2, $l6, (($l5 === 0)) ? 1299584 : $l8, $l5, (($l7 === 0)) ? 1299584 : $l9, $l7, $l1);
$t43 = namespace\__loadI64($l3 + 40);
F1139::run($l9, $l7, $t43);
$t44 = namespace\__loadI64($l3 + 64);
F1139::run($l8, $l5, $t44);
$t45 = namespace\__loadI64($l3 + 88);
F1139::run($l2, $l6, $t45);
B35:
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
B30:
namespace\f45(1655539833, 35);
namespace\__trap();
B29:
namespace\f48(1655539833, 51);
namespace\__trap();
}
}
