<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2462 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l9 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = ($l0 + (((($l6 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l11 = (namespace\__loadI3216U((($l10 + 752) & 0xFFFFFFFF)));
$l10 = (namespace\__loadI3216U((($l10 + 754) & 0xFFFFFFFF)));
if ((($l11 >= $l10))) { goto B23; }
$l12 = (namespace\__loadI64($l0 + 624));
$l13 = (namespace\__loadI64($l8 + 8));
$l14 = $l10;
$l15 = $l11;
$l16 = (F2346::run($l13, (\is_int($v64 = $l14 - $l15) ? $v64 : namespace\__sub64($l14, $l15))));
namespace\__storeI32($l9 + 28, $l16);
$l6 = (((($l13 ^ \PHP_INT_MIN) < (512 ^ \PHP_INT_MIN))) ? $l13 : 512) << (3 & 63);
$l17 = (((64 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : 64;
$l10 = (int)(($l12 !== 0));
$l18 = (int)(($l12 === 0));
$l19 = (namespace\__loadI32($l8));
$l20 = $l7 & 255;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = ($l19 + 27) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = $l15;
if ((($l23 === $l14))) { goto B23; }
if ((($l16 === 0))) { goto B23; }
$l15 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l24 = 1 << ($l23 & 63);
if (($l18)) { goto B61; }
if (((($l10 & 1) === 0))) { goto B64; }
$l6 = 0;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = ($l6 & 0xFFFFFFFF);
$l10 = ($l22 + ((($l11 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l25 = $l11;
$l26 = $l6;
if ((($l13 === $l26))) { goto B73; }
if ((($l20 === 0))) { goto B80; }
$l6 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
$l11 = ($l25 + 1) & 0xFFFFFFFF;
$l27 = (namespace\__loadI328U($l10));
$l10 = ($l10 + 28) & 0xFFFFFFFF;
if ((($l27 !== $l20))) { continue 1; }
B80:
break;
}
$l6 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
$l10 = (namespace\__loadI3216U((((($l19 + ((($l25 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF)));
if (((($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B94; }
$l21 = -1;
goto B64;
B94:
$l21 = (namespace\__loadI64((((namespace\__loadI32($l0 + 616)) + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) | $l21;
continue 1;
B73:
break;
}
if ((($l21 === 0))) { goto B23; }
B64:
$l10 = 0;
if (((($l21 & $l24) === 0))) { continue 1; }
B61:
$t21 = namespace\__loadI64($l0 + 600);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN)))) { goto B48; }
$t23 = namespace\__loadI64($l0 + 576);
$l11 = (namespace\__loadI3216U((((namespace\__loadI32($l0 + 592)) + (((($l23 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l11 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN)))) { continue 1; }
$l25 = (namespace\__loadI32((((namespace\__loadI32($l0 + 568)) + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l27 = $l25 >> (16 & 31);
$l25 = $l25 & 65535;
if ((($l27 >= $l25))) { continue 1; }
break;
}
$l6 = $l27;
$l26 = (\is_int($v64 = $l6 * 5) ? $v64 : namespace\__mul64($l6, 5));
$t30 = namespace\__loadI64($l0 + 552);
if ((!(($l26 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN)))) { goto B134; }
$t33 = namespace\__loadI32((((namespace\__loadI32($l0 + 544)) + (((($l26 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l28 = ($l18 | ((int)(($t33 > 83886079)))) | ((int)(namespace\__ltu64(1, ((\is_int($v64 = $l25 - $l6) ? $v64 : namespace\__sub64($l25, $l6))))));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = (namespace\__loadI64($l8 + 8));
if (($l16)) { goto B148; }
$l16 = 0;
continue 2;
B148:
$l26 = ((($l13 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l13;
$l27 = ((namespace\__mul32((($l6 & 0xFFFFFFFF)), 28)) + 20) & 0xFFFFFFFF;
$l25 = ($l27 + $l19) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l26 === $l6))) { continue 3; }
if ((($l20 === 0))) { goto B162; }
if ((((namespace\__loadI328U((($l25 + 7) & 0xFFFFFFFF))) !== $l20))) { goto B161; }
B162:
if (($l18)) { goto B169; }
$l22 = (namespace\__loadI3216U($l25));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B169; }
if (((((namespace\__loadI64((((namespace\__loadI32($l0 + 616)) + (($l22 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) & $l24) === 0))) { goto B161; }
B169:
F1909::run(($l9 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l11, $l6, $l7, 0, $l17, ($l9 + 28) & 0xFFFFFFFF, $l8);
if ((((namespace\__loadI64($l9 + 8)) !== 1))) { goto B185; }
$l29 = (namespace\__loadI64($l9 + 16));
if ((($l28 === 0))) { goto B184; }
$l10 = ((int)(($l12 !== 0))) | $l10;
goto B183;
B185:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
goto B182;
B184:
$l26 = (namespace\__loadI64($l8 + 8));
$l23 = ((($l29 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN))) ? $l29 : $l26;
$l25 = ((namespace\__loadI32($l8)) + $l27) & 0xFFFFFFFF;
$l26 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l26 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B183; }
$l13 = -1;
$l27 = (namespace\__loadI3216U($l25));
if ((!(($l27 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B210; }
$l13 = (namespace\__loadI64((((namespace\__loadI32($l0 + 616)) + (($l27 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) | $l21;
B210:
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
$l25 = ($l25 + 28) & 0xFFFFFFFF;
$l21 = $l13;
continue 1;
}
B183:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l6 = ((($l6 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l29 : $l6;
B182:
$l19 = (namespace\__loadI32($l8));
$l16 = (namespace\__loadI32($l9 + 28));
continue 2;
B161:
$l27 = ($l27 + 28) & 0xFFFFFFFF;
$l25 = ($l25 + 28) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
break;
}
B134:
break;
}
namespace\f48(1526019093, 178);
namespace\__trap();
B48:
namespace\f48(1526019093, 133);
namespace\__trap();
B23:
$__bloodpdfEngineG0 = ($l9 + 32) & 0xFFFFFFFF;
}
}
