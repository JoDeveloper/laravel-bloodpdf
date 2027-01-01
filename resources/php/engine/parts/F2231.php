<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2231 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
F1161::run(($l8 + 96) & 0xFFFFFFFF, $l4, $l5);
$t0 = namespace\__loadI3216U($l8 + 126);
F142::run(($l8 + 76) & 0xFFFFFFFF, $l4, $t0);
$l9 = (namespace\__loadI328U($l8 + 93));
if ((($l9 === 0))) { goto B26; }
$l10 = (namespace\__loadI3216U($l8 + 124));
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = (namespace\__loadI3216U($l8 + 84));
if ((($l14 > 13))) { goto B36; }
$l15 = 0;
if (($l10 & 65535)) { goto B25; }
$t7 = namespace\__loadI32($l4 + 96);
$l11 = (namespace\__loadI64($l4 + 104));
F1163::run(($l8 + 64) & 0xFFFFFFFF, (($l11 === 0)) ? 1299392 : $t7, $l11, ($l5 & 0xFFFFFFFF));
if ((((namespace\__loadI328U($l8 + 64)) !== 1))) { goto B25; }
$l11 = (namespace\__loadI6416U($l8 + 72));
if ((($l11 === 0))) { goto B25; }
$l13 = (namespace\__loadI6432U($l8 + 68));
$l11 = (\is_int($v64 = $l13 + $l11) ? $v64 : namespace\__add64($l13, $l11));
if (((((namespace\__loadI64($l4 + 80)) ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B25; }
$l16 = (namespace\__loadI32($l4 + 72));
$l12 = 0;
$l17 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = ($l16 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l17))) { goto B36; }
$l18 = (namespace\__loadI328U($l15));
if (((((($l18 + 4294967169) & 0xFFFFFFFF) & 255) < 161))) { goto B26; }
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
if ((((($l18 + 4294967256) & 0xFFFFFFFF) < 2))) { goto B77; }
$l15 = ($l15 + 1) & 0xFFFFFFFF;
if ((($l18 !== 92))) { continue 1; }
B77:
break;
}
$l12 = 1;
continue 1;
}
B36:
if ((($l9 !== 255))) { goto B26; }
$l15 = (namespace\__loadI3216U($l8 + 88));
$l9 = $l15 & 8;
if ((($l14 < 14))) { goto B96; }
if (((($l10 & 65535) === 0))) { goto B26; }
if ((($l3 <= $l14))) { goto B26; }
goto B95;
B96:
if (($l9)) { goto B26; }
B95:
if (($l15 & 18)) { goto B26; }
if (((($l15 & 12) === 4))) { goto B26; }
if ((((namespace\__loadF32($l8 + 80)) != (0.0)))) { goto B26; }
$l15 = 0;
if (((namespace\__loadI3216U($l8 + 86)) & 65535)) { goto B25; }
$l15 = ($l8 + 90) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l1 + 8)) !== 0))) { goto B120; }
namespace\f98($l1, 1094524, 32);
F424::run($l1, $l6 * (4.166666667249075E-8));
namespace\f98($l1, 1094753, 4);
B120:
$l17 = $l10;
F1474::run($l2, $l1, $l15);
$t36 = namespace\__loadF32($l8 + 76);
F2232::run($l2, $l1, $l14, $t36);
$t37 = namespace\__loadI328U($l0 + 272);
$t38 = namespace\__loadI328U($l0 + 273);
$l3 = $t37 & ($t38 ^ 1);
if (((($l3 & 1) === 0))) { goto B132; }
$t40 = namespace\__loadI32($l8 + 120);
F1420::run($l0, $l1, $t40);
B132:
$l19 = $l17 & 65535;
$l20 = (namespace\__loadF32($l8 + 104));
$l7 = $l6 - $l7;
F2233::run($l2, $l1, $l20, $l7);
$l21 = (namespace\__loadI6432U($l8 + 112));
if ((($l14 < 14))) { goto B152; }
$l15 = (namespace\__loadI32($l8 + 116));
if ((($l15 === 4294967295))) { goto B152; }
$l22 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
if (((($l19 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B150; }
$l17 = $l22;
$l23 = $l15;
$l24 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === 0))) { goto B152; }
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : namespace\__add64($l17, -1));
$l25 = (F1331::run($l4, $l24));
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
if (((((int)((((\abs($l25))) > (0.001)))) === 0))) { continue 1; }
break;
}
namespace\f98($l1, 1068939, 2);
$l24 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l13 = 0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = $l17;
if ((($l22 === $l11))) { goto B151; }
$l17 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l6 = (F1331::run($l4, (\is_int($v64 = $l23 + $l11) ? $v64 : namespace\__add64($l23, $l11))));
if (((((int)(((\abs($l6)) > (0.001)))) === 0))) { continue 1; }
F2234::run($l1, $l4, (\is_int($v64 = $l13 + $l21) ? $v64 : namespace\__add64($l13, $l21)), (\is_int($v64 = $l24 + $l11) ? $v64 : namespace\__add64($l24, $l11)));
namespace\f98($l1, 1094222, 2);
F716::run($l1, -$l6);
namespace\f98($l1, 1069070, 2);
$l13 = $l17;
continue 1;
}
B152:
if ((($l14 > 13))) { goto B199; }
if (((($l12 & 1) === 0))) { goto B202; }
F2235::run($l8, $l4, $l5);
$l11 = (namespace\__loadI64($l8 + 16));
namespace\__storeI64($l8 + 40, $l11);
namespace\__storeI64($l8 + 32, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l8 + 24, (namespace\__loadI64($l8)));
F1635::run($l1, ($l8 + 24) & 0xFFFFFFFF);
if ((($l11 < 1))) { goto B214; }
namespace\f64(($l8 + 24) & 0xFFFFFFFF);
B214:
namespace\f98($l1, 1094828, 4);
goto B148;
B202:
namespace\f99($l1, 40);
if (((($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B223; }
$l17 = (namespace\__loadI64($l4 + 80));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B149; }
B223:
namespace\f48(741830988, 313);
namespace\__trap();
B199:
namespace\f99($l1, 60);
F2234::run($l1, $l4, $l21, (\is_int($v64 = $l21 + $l19) ? $v64 : namespace\__add64($l21, $l19)));
namespace\f98($l1, 1094827, 5);
goto B148;
B151:
F2234::run($l1, $l4, (\is_int($v64 = $l13 + $l21) ? $v64 : namespace\__add64($l13, $l21)), (\is_int($v64 = $l21 + $l19) ? $v64 : namespace\__add64($l21, $l19)));
namespace\f98($l1, 1095578, 6);
goto B148;
B150:
namespace\f45(741830988, 273);
namespace\__trap();
B149:
$t62 = namespace\__loadI32($l4 + 72);
namespace\f213($l1, (((($l17 === 0)) ? 1299392 : $t62) + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l11 - $l13) ? $v64 : namespace\__sub64($l11, $l13)));
namespace\f99($l1, 41);
F697::run($l1, 174740512);
B148:
if ((($l9 === 0))) { goto B251; }
F2236::run(($l8 + 52) & 0xFFFFFFFF, $l4, ($l5 & 0xFFFFFFFF));
if ((((namespace\__loadI328U($l8 + 52)) !== 1))) { goto B251; }
$l5 = (namespace\__loadI6416U($l8 + 60));
$l15 = (namespace\__loadI32($l8 + 56));
$l11 = (namespace\__loadI64($l4 + 128));
if ((namespace\__ltu64($l11, ((\is_int($v64 = $l5 + $l15) ? $v64 : namespace\__add64($l5, $l15)))))) { goto B251; }
$t70 = namespace\__loadI32($l4 + 120);
F1481::run($l2, $l1, (((($l11 === 0)) ? 1299392 : $t70) + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l5, $l20, $l7);
B251:
$l15 = 1;
if (((($l3 & 1) === 0))) { goto B25; }
namespace\f98($l1, 1095620, 4);
goto B25;
B26:
$l15 = 0;
B25:
$__bloodpdfEngineG0 = ($l8 + 128) & 0xFFFFFFFF;
return $l15;
}
}
