<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1871 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l7 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if ((($l6 >= 32))) { goto B15; }
$t1 = namespace\__loadI64($l1 + 136);
$l8 = (namespace\__loadI32($l0 + 88));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B18; }
$l8 = ((namespace\__loadI32($l1 + 128)) + ((($l8 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadF64($l8 + 32));
$l10 = (namespace\__loadF64($l8 + 64));
F1625::run(($l7 + 320) & 0xFFFFFFFF, $l0);
$l11 = (namespace\__loadF64($l7 + 328));
$l12 = $l9 + ($l10 + $l11);
$l13 = (namespace\__loadI6416U($l0 + 104));
$l14 = (namespace\__loadI6432U($l0 + 100));
$l8 = ($l2 + 216) & 0xFFFFFFFF;
$l15 = $l4 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B45; }
$t11 = namespace\__loadI64($l8);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN)))) { goto B45; }
F1285::run(($l7 + 8) & 0xFFFFFFFF, $l2, $l14);
if (($l15)) { goto B42; }
$l16 = (namespace\__loadI32($l7 + 288));
if ((($l16 < 14))) { goto B42; }
$t16 = namespace\__loadI64($l3 + 32);
if ((!namespace\__ltu64(((($l16 + 4294967282) & 0xFFFFFFFF)), $t16))) { goto B42; }
$l17 = (namespace\__loadI328U($l0 + 106));
if ((($l17 !== 1))) { goto B61; }
if ((($l9 > (0.0)))) { goto B44; }
B61:
if ((((namespace\__loadI328U($l7 + 305)) === 0))) { goto B69; }
$l10 = (namespace\f1665((namespace\__loadF64($l7 + 232))));
goto B43;
B69:
if ((($l17 !== 3))) { goto B42; }
$t26 = namespace\__loadF64($l7 + 232);
$t27 = namespace\__loadF64($l0 + 8);
$l10 = $t26 + ($l11 - $t27);
goto B43;
B45:
$l15 = ($l6 + 1) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l0 + 40));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B15; }
F1871::run(((namespace\__loadI32($l0 + 32)) + $l8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l15);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l8 = ($l8 + 112) & 0xFFFFFFFF;
continue 1;
}
B44:
$t31 = namespace\__loadF64($l7 + 240);
$l10 = (F110::run($l3, $l16, $t31)) + $l12;
B43:
namespace\__storeF64($l7 + 232, $l10);
B42:
$t33 = namespace\f69($l5, 312, 4100367623);
namespace\__copy($__bloodpdfEngineM, $t33, ($l7 + 8) & 0xFFFFFFFF, 312);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B18:
namespace\f48(2050183811, 9);
namespace\__trap();
B15:
$__bloodpdfEngineG0 = ($l7 + 352) & 0xFFFFFFFF;
}
}
