<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F913 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l10 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = ($l0 + 2000) & 0xFFFFFFFF;
$l12 = (namespace\__loadF64($l8));
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = ($l2 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l13))) { goto B16; }
$l15 = 0;
$t2 = namespace\__loadI64($l0 + 1424);
$l16 = (namespace\__loadI32($l14));
if ((!(($l16 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B22; }
$l15 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B22:
$t7 = namespace\__loadI64($l0 + 264);
if ((!(($l15 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B12; }
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$t10 = namespace\__loadI328U((((((namespace\__loadI32($l0 + 256)) + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3094) & 0xFFFFFFFF));
if ((($l4 ^ $t10) & 1)) { continue 1; }
break;
}
F574::run(($l10 + 40) & 0xFFFFFFFF, $l0, $l1, $l16, $l5, $l6, $l7, 0, 0.0);
$t12 = namespace\__loadI32($l10 + 128);
F111::run(($l10 + 8) & 0xFFFFFFFF, $t12, $l11);
$t13 = namespace\__loadF64($l10 + 32);
$t14 = namespace\__loadF64($l10 + 40);
$t15 = namespace\__loadF64($l10 + 8);
$l12 = $l12 + $t15;
$t16 = namespace\__loadF64($l10 + 48);
F113::run($l0, ($l10 + 40) & 0xFFFFFFFF, $t13 - $t14, $l12 - $t16);
$t17 = namespace\__loadF64($l10 + 64);
$t18 = namespace\__loadF64($l10 + 24);
$l12 = ($l12 + $t17) + $t18;
namespace\__storeF64($l8, $l12);
namespace\f114($l9, ($l10 + 40) & 0xFFFFFFFF);
continue 1;
B16:
break;
}
$__bloodpdfEngineG0 = ($l10 + 144) & 0xFFFFFFFF;
return;
B12:
namespace\f48(462251211, 15);
namespace\__trap();
}
}
