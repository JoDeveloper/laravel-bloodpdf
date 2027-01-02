<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2321 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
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
$l7 = ($__bloodpdfEngineG0 - 10432) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = (namespace\__loadI64($l0 + 3088));
if (((((int)(($l8 === 0))) === 0))) { goto B25; }
$l9 = 0;
$l10 = 0;
$l8 = 0;
$l1 = 0;
goto B24;
B25:
$l11 = (namespace\__loadF64($l0 + 4888));
$l12 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B40; }
namespace\__store24($l7 + 5392, 0, $l8, $l12);
F767::run(($l7 + 5392) & 0xFFFFFFFF, $l8, $l8, 3408609177);
$l12 = (namespace\__loadI32($l7 + 5392));
$l8 = (namespace\__loadI64($l7 + 5400));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l7 + 5408)), $l8, $l12);
B40:
$l13 = (int)(($l11 > (0.0)));
namespace\__storeI64($l7 + 10408, 0);
namespace\__storeI64($l7 + 10416, 0);
namespace\__storeI64($l7 + 10424, 0);
$l14 = ($l0 + 1328) & 0xFFFFFFFF;
$l15 = ($l0 + 2192) & 0xFFFFFFFF;
$l16 = ($l0 + 1944) & 0xFFFFFFFF;
$l17 = ($l0 + 2840) & 0xFFFFFFFF;
F768::run(($l7 + 5392) & 0xFFFFFFFF, $l12, $l14, $l15, $l16, $l17, $l6, 0);
$l9 = 4294967295;
$l10 = (namespace\__loadI64($l7 + 8040));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B69; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l7 + 8032)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
B69:
$l3 = ($l13) ? $l11 : $l3;
$l18 = ($l7 + 9816) & 0xFFFFFFFF;
$l19 = ($l7 + 9688) & 0xFFFFFFFF;
$l20 = ($l7 + 8416) & 0xFFFFFFFF;
$l21 = ($l7 + 9744) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = $l9;
if ((($l1 === 4294967295))) { goto B83; }
$l8 = $l1;
if ((($l1 < $l2))) { goto B90; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B23; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l7 + 8032)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26)) !== 1))) { goto B90; }
$l9 = 0;
$t19 = namespace\__loadI64($l7 + 7824);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN)))) { goto B100; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l7 + 7816)) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B100:
$t23 = namespace\__loadI64($l7 + 6128);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN)))) { goto B22; }
$l13 = ((namespace\__loadI32($l7 + 6120)) + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l13 + 3059)) === 20))) { goto B90; }
$t29 = ((namespace\__loadI328U($l13 + 3060)) + 4294967294) & 0xFFFFFFFF;
if ($t29 === 0) { goto B118; } elseif ($t29 === 1) { goto B116; } else { goto B117; }
B118:
F1160::run(($l7 + 5168) & 0xFFFFFFFF, ($l7 + 5392) & 0xFFFFFFFF, $l5, $l1, $l19, 1245920, 1299584, 0, 0, 0, 0.0, 0.0, 0.0, 0.0);
namespace\__storeI328($l7 + 5275, (namespace\__loadI328U($l7 + 5275)) | 16);
namespace\f145(($l7 + 10408) & 0xFFFFFFFF, ($l7 + 5168) & 0xFFFFFFFF);
goto B90;
B117:
$l10 = (namespace\__loadI64((($l13 + 2616) & 0xFFFFFFFF)));
$t32 = namespace\__loadI64((($l13 + 2608) & 0xFFFFFFFF));
if (((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t32) === 0))) { goto B129; }
$l13 = (F1356::run(($l7 + 5392) & 0xFFFFFFFF, $l5, $l1, $l9, 1245920));
F703::run(($l7 + 5056) & 0xFFFFFFFF, 0, $l9);
$l10 = (F143::run(($l7 + 5056) & 0xFFFFFFFF, $l21));
$l22 = (namespace\__loadI64($l7 + 9752));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B21; }
$l9 = (namespace\__loadI32($l7 + 9744));
if ((((namespace\__loadI64($l7 + 9760)) !== 0))) { goto B146; }
namespace\__store24($l7 + 40, 0, $l22, $l9);
namespace\f144(($l7 + 40) & 0xFFFFFFFF, $l22, $l22, 709401675);
namespace\__storeI32($l7 + 9748, 0);
namespace\__storeI64($l7 + 9760, (namespace\__loadI64($l7 + 56)));
namespace\__storeI64($l7 + 9752, (namespace\__loadI64($l7 + 48)));
$l9 = (namespace\__loadI32($l7 + 40));
namespace\__storeI32($l7 + 9744, $l9);
B146:
namespace\__storeI32((($l9 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 684, $l13);
namespace\f145(($l7 + 10408) & 0xFFFFFFFF, ($l7 + 5056) & 0xFFFFFFFF);
goto B90;
B129:
$l10 = (namespace\__loadI64($l7 + 10416));
F771::run(($l7 + 5392) & 0xFFFFFFFF, $l5, $l1, $l3, $l4, 1245920, 0, 0.0, ($l7 + 10408) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l7 + 10416));
$l22 = ((($l22 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l10 : $l22;
$l9 = namespace\__mul32((($l10 & 0xFFFFFFFF)), 112);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === $l10))) { goto B90; }
$t47 = namespace\__loadI64($l7 + 10416);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t47 ^ \PHP_INT_MIN)))) { goto B20; }
$t50 = namespace\__loadI32((((((namespace\__loadI32($l7 + 10408)) + $l9) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF));
F537::run(($l7 + 40) & 0xFFFFFFFF, $t50, $l20);
$t51 = namespace\__loadI64($l7 + 10416);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t51 ^ \PHP_INT_MIN)))) { goto B19; }
$t53 = namespace\__loadF64($l7 + 64);
$l13 = ((namespace\__loadI32($l7 + 10408)) + $l9) & 0xFFFFFFFF;
$t55 = namespace\__loadF64($l13);
$l11 = $t53 - $t55;
if (((((int)(((\abs($l11)) > (0.0001)))) === 0))) { goto B188; }
F580::run(($l7 + 5392) & 0xFFFFFFFF, $l13, $l11, 0.0);
B188:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l9 = ($l9 + 112) & 0xFFFFFFFF;
continue 1;
}
B116:
F1160::run(($l7 + 5280) & 0xFFFFFFFF, ($l7 + 5392) & 0xFFFFFFFF, $l5, $l1, $l19, 1245920, 1299584, 0, 0, 0, 0.0, 0.0, 0.0, 0.0);
namespace\f145($l18, ($l7 + 5280) & 0xFFFFFFFF);
B90:
$l9 = 4294967295;
$l10 = (namespace\__loadI64($l7 + 8040));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { continue 1; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l7 + 8032)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8));
continue 1;
}
B83:
namespace\__copy($__bloodpdfEngineM, ($l7 + 40) & 0xFFFFFFFF, ($l7 + 5392) & 0xFFFFFFFF, 5016);
F772::run(($l7 + 40) & 0xFFFFFFFF, $l12, $l14, $l15, $l16, $l17, $l6, $l5);
$l1 = (namespace\__loadI32($l7 + 10408));
$l9 = (namespace\__loadI32($l7 + 10412));
$l8 = (namespace\__loadI64($l7 + 10416));
$l10 = (namespace\__loadI64($l7 + 10424));
B24:
namespace\__storeI64($l7 + 32, $l10);
namespace\__storeI64($l7 + 24, $l8);
namespace\__storeI32($l7 + 20, $l9);
namespace\__storeI32($l7 + 16, $l1);
$t65 = namespace\__loadI32($l6);
$l10 = (namespace\__loadI64($l6 + 8));
$l9 = (($l10 === 0)) ? 1299584 : $t65;
$t67 = F1184::run($l0, $l5, $l9, $l10);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B237; }
F1197::run($l0, $l1, 0, $l5);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l1 = ($l1 + 112) & 0xFFFFFFFF;
continue 1;
}
B237:
namespace\__storeI328($l7 + 7, 0);
namespace\__storeF64($l7 + 8, (namespace\__loadF64($l0 + 5008)));
$t70 = namespace\__loadF64($l0 + 4864);
$t71 = namespace\__loadF64($l0 + 4880);
F2331::run($l0, ($l7 + 16) & 0xFFFFFFFF, $t70 + $t71, ($l7 + 8) & 0xFFFFFFFF, ($l7 + 7) & 0xFFFFFFFF, $l5, $l9, $l10);
namespace\__storeF64($l0 + 5008, (namespace\__loadF64($l7 + 8)));
$__bloodpdfEngineG0 = ($l7 + 10432) & 0xFFFFFFFF;
return;
B23:
namespace\f48(354700837, 30);
namespace\__trap();
B22:
namespace\f48(354700837, 43);
namespace\__trap();
B21:
namespace\f48(354700837, 132);
namespace\__trap();
B20:
namespace\f48(354700837, 165);
namespace\__trap();
B19:
namespace\f48(354700837, 168);
namespace\__trap();
}
}
