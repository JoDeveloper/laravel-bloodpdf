<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1619 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l6 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (namespace\__loadF64($l3 + 16));
if ((($l7 <= (0.0)))) { goto B31; }
$l8 = (namespace\__loadF64($l3 + 24));
if ((($l8 <= (0.0)))) { goto B31; }
F1012::run($l0, $l3, $l4);
$l9 = ($l5 + 3056) & 0xFFFFFFFF;
$l10 = ($l5 + 1232) & 0xFFFFFFFF;
$l11 = ($l5 + 1080) & 0xFFFFFFFF;
$l12 = (namespace\__loadF64($l3 + 8));
$l13 = $l12 + (0.01);
$l14 = (namespace\__loadF64($l3));
$l15 = $l14 + (0.01);
$l16 = ($l8 + $l12) + (-0.01);
$l17 = ($l7 + $l14) + (-0.01);
$l18 = ($l6 + 96) & 0xFFFFFFFF;
$l19 = (namespace\__loadF64($l2 + 8));
$l20 = (namespace\__loadF64($l2));
$l21 = (namespace\__loadF64($l2 + 24));
$l22 = (namespace\__loadF64($l2 + 16));
$l23 = (namespace\__loadI64($l1 + 224));
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l23))) { goto B68; }
$l25 = $l24 ^ -1;
$l26 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l24 = $l26;
$t12 = namespace\__loadI64($l1 + 200);
$t13 = namespace\__loadI32($l1 + 216);
$l25 = (\is_int($v64 = $l23 + $l25) ? $v64 : namespace\__add64($l23, $l25));
$l3 = (namespace\__loadI32((($t13 + (((($l25 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { continue 1; }
$l24 = $l26;
$l4 = ((namespace\__loadI32($l1 + 192)) + ((($l3 * 48) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = (namespace\__loadF64($l4 + 24));
if ((($l7 <= (0.0)))) { continue 1; }
$l24 = $l26;
$l8 = (namespace\__loadF64($l4 + 32));
if ((($l8 <= (0.0)))) { continue 1; }
if ((($l25 === 0))) { goto B94; }
$l24 = (\is_int($v64 = $l25 + -1) ? $v64 : namespace\__add64($l25, -1));
$t22 = namespace\__loadI64($l5 + 2560);
if ((!(($l24 ^ \PHP_INT_MIN) < ($t22 ^ \PHP_INT_MIN)))) { goto B67; }
$l3 = ((namespace\__loadI32($l5 + 2552)) + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l6 + 120) & 0xFFFFFFFF, ($l3 + 304) & 0xFFFFFFFF, 56);
namespace\__copy($__bloodpdfEngineM, ($l6 + 72) & 0xFFFFFFFF, ($l3 + 360) & 0xFFFFFFFF, 48);
$l3 = ($l3 + 432) & 0xFFFFFFFF;
goto B93;
B94:
namespace\__copy($__bloodpdfEngineM, ($l6 + 120) & 0xFFFFFFFF, $l11, 56);
namespace\__copy($__bloodpdfEngineM, ($l6 + 72) & 0xFFFFFFFF, $l10, 48);
$l3 = $l9;
B93:
namespace\__storeI3216($l6 + 68, (namespace\__loadI3216U($l3)));
namespace\__storeI328($l6 + 70, (namespace\__loadI328U((($l3 + 2) & 0xFFFFFFFF))));
F1620::run($l6, ($l6 + 68) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF, $l22, $l21, $l7, $l8);
$l27 = (namespace\__loadF64($l6 + 8));
$l24 = $l26;
$l28 = (namespace\__loadF64($l6));
if (((((int)(($l28 >= (0.01)))) === 0))) { continue 1; }
$l24 = $l26;
if (((((int)(($l27 >= (0.01)))) === 0))) { continue 1; }
F1621::run(($l6 + 66) & 0xFFFFFFFF, ($l6 + 68) & 0xFFFFFFFF);
$l3 = (namespace\__loadI328U($l6 + 67));
$t32 = namespace\__loadI328U($l6 + 66);
F1622::run(($l6 + 40) & 0xFFFFFFFF, $t32, $l20, $l22, $l14, $l28, ($l6 + 72) & 0xFFFFFFFF);
$l29 = (namespace\__loadI328U($l6 + 56));
$l30 = (namespace\__loadF64($l6 + 48));
$l31 = (namespace\__loadF64($l6 + 40));
F1622::run(($l6 + 16) & 0xFFFFFFFF, $l3, $l19, $l21, $l12, $l27, $l18);
$l24 = $l26;
if (((($l28 + $l31) <= $l15))) { continue 1; }
$l24 = $l26;
$l8 = (namespace\__loadF64($l6 + 16));
if (((($l27 + $l8) <= $l13))) { continue 1; }
$l24 = $l26;
if ((($l31 >= $l17))) { continue 1; }
$l32 = (namespace\__loadF64($l6 + 24));
$l3 = 0;
$l29 = $l29 & 1;
$l33 = (namespace\__loadI328U($l6 + 32)) & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l8 < $l16))) === 0))) { goto B66; }
if ((($l3 > 255))) { goto B66; }
$l7 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l7 < $l17))) === 0))) { goto B163; }
if ((($l3 > 255))) { goto B163; }
F1623::run($l0, $l4, $l2, $l7, $l8, $l28, $l27);
if ((($l29 === 0))) { goto B171; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l7 = $l30 + $l7;
continue 1;
B171:
break;
}
$l3 = ($l3 + 1) & 0xFFFFFFFF;
B163:
if ((($l33 === 0))) { goto B66; }
$l8 = $l32 + $l8;
continue 1;
}
B68:
F1482::run($l0);
goto B31;
B67:
namespace\f48(646540957, 72);
namespace\__trap();
B66:
$l24 = $l26;
continue 1;
}
B31:
$__bloodpdfEngineG0 = ($l6 + 176) & 0xFFFFFFFF;
}
}
