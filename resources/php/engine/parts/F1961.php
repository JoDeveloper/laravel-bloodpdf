<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1961 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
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
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 13344) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__fill($__bloodpdfEngineM, ($l6 + 3752) & 0xFFFFFFFF, 0, 56);
namespace\__fill($__bloodpdfEngineM, ($l6 + 3648) & 0xFFFFFFFF, 0, 56);
$l7 = ($l0 + 4544) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l0 + 4552));
$l9 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l10 = ($l8 & 0xFFFFFFFF);
$l11 = ($l10 << (5 & 31)) & 0xFFFFFFFF;
$l12 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l13 = (namespace\__loadI32($l0 + 4544));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === -1))) { goto B39; }
$l10 = ($l13 + $l11) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64((($l10 + 4294967280) & 0xFFFFFFFF)));
$t4 = namespace\__loadI64((($l10 + 4294967272) & 0xFFFFFFFF));
$l15 = (int)(($l14 < -6917529027641081856));
if ((((($l15) ? (((($l14 >> 56) & 255)) & 31) : $t4) !== 8))) { goto B45; }
$l10 = ($l10 + 4294967264) & 0xFFFFFFFF;
$t6 = namespace\__loadI32($l10);
if ((((namespace\f21(($l15) ? $l10 : $t6, 1058167, 8)) === 0))) { goto B44; }
B45:
$l11 = ($l11 + 4294967264) & 0xFFFFFFFF;
$l12 = ($l12 + 4294967295) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
continue 1;
B44:
break;
}
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B36; }
$l11 = (namespace\__loadI32($l10 + 24));
$l10 = ($l11 + 1) & 0xFFFFFFFF;
$l11 = ((($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) < ($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11))) ? 2147483647 : $l10;
if ((((namespace\__loadI64($l0 + 4560)) !== 0))) { goto B72; }
namespace\__store24($l6 + 13264, 0, $l8, $l13);
F1403::run(($l6 + 13264) & 0xFFFFFFFF, $l8, $l8, 3114795723);
$l13 = (namespace\__loadI32($l6 + 13264));
$l9 = (namespace\__loadI64($l6 + 13272));
namespace\__store24($l0 + 4544, (namespace\__loadI64($l6 + 13280)), $l9, $l13);
B72:
namespace\__storeI32((($l13 + (($l12 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24, $l11);
$l10 = ((($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11) > namespace\__s32(1))) ? $l11 : 1;
goto B38;
B39:
$l11 = ((namespace\__loadI32($l0 + 4968)) + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B37; }
namespace\__storeI32($l0 + 4968, $l11);
namespace\__storeI32($l6 + 13292, 0);
namespace\__storeI32($l6 + 13288, $l11);
namespace\__store24($l6 + 13264, 0, 8, 1058167);
F1747::run($l7, ($l6 + 13264) & 0xFFFFFFFF);
$l10 = (namespace\__loadI32($l0 + 4968));
B38:
$t19 = namespace\__loadI64($l0 + 736);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN)))) { goto B110; }
$t21 = namespace\__loadI32($l0 + 728);
namespace\__copy($__bloodpdfEngineM, ($l6 + 10112) & 0xFFFFFFFF, ($t21 + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3152);
F130::run(($l6 + 10112) & 0xFFFFFFFF);
$l12 = (namespace\__loadI328U($l6 + 13253));
$l7 = (namespace\__loadI328U($l6 + 13252));
F597::run(($l6 + 88) & 0xFFFFFFFF, ($l0 + 2136) & 0xFFFFFFFF, $l2);
F597::run(($l6 + 72) & 0xFFFFFFFF, ($l0 + 2264) & 0xFFFFFFFF, $l2);
$t24 = namespace\__loadI64($l0 + 736);
$l9 = (namespace\__loadI64($l6 + 88));
$l11 = ((($l9 & 255) === 0)) ? $l4 : ((((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF));
if ((!(($l11 ^ \PHP_INT_MIN) < ($t24 ^ \PHP_INT_MIN)))) { goto B123; }
$l9 = (namespace\__loadI64($l6 + 72));
$t28 = namespace\__loadI32($l0 + 728);
namespace\__copy($__bloodpdfEngineM, ($l6 + 6960) & 0xFFFFFFFF, ($t28 + ((($l11 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3152);
F130::run(($l6 + 6960) & 0xFFFFFFFF);
$t29 = namespace\__loadI64($l0 + 736);
$l16 = ((($l9 & 255) === 0)) ? $l3 : ((((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF));
if ((!(($l16 ^ \PHP_INT_MIN) < ($t29 ^ \PHP_INT_MIN)))) { goto B135; }
$t31 = namespace\__loadI32($l0 + 728);
namespace\__copy($__bloodpdfEngineM, ($l6 + 3808) & 0xFFFFFFFF, ($t31 + ((($l16 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3152);
F130::run(($l6 + 3808) & 0xFFFFFFFF);
$t32 = namespace\__loadI32($l6 + 9128);
$l9 = (namespace\__loadI64($l6 + 9136));
F1962::run(($l6 + 3752) & 0xFFFFFFFF, $l0, (($l9 === 0)) ? 1299584 : $t32, $l9, $l2);
namespace\f888(($l6 + 6960) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l6 + 3760));
namespace\__storeI64($l6 + 3760, 0);
namespace\__storeI64($l6 + 3728, $l9);
$l9 = (namespace\__loadI64($l6 + 3768));
namespace\__storeI64($l6 + 3768, 0);
namespace\__storeI64($l6 + 3736, $l9);
$l9 = (namespace\__loadI64($l6 + 3776));
namespace\__storeI64($l6 + 3776, 0);
namespace\__storeI64($l6 + 3744, $l9);
namespace\__storeI64($l6 + 3704, (namespace\__loadI64($l6 + 3784)));
namespace\__storeI64($l6 + 3712, (namespace\__loadI64($l6 + 3792)));
namespace\__storeI64($l6 + 3720, (namespace\__loadI64($l6 + 3800)));
namespace\__storeI64($l6 + 3792, 0);
namespace\__storeI64($l6 + 3800, 0);
namespace\__storeI64($l6 + 3784, 0);
$l15 = (namespace\__loadI328U($l6 + 3753));
$l13 = (namespace\__loadI328U($l6 + 3752));
$t42 = namespace\__loadI32($l6 + 5976);
$l9 = (namespace\__loadI64($l6 + 5984));
F1962::run(($l6 + 3648) & 0xFFFFFFFF, $l0, (($l9 === 0)) ? 1299584 : $t42, $l9, $l2);
namespace\f888(($l6 + 3808) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l6 + 3656));
namespace\__storeI64($l6 + 3656, 0);
namespace\__storeI64($l6 + 3624, $l9);
$l9 = (namespace\__loadI64($l6 + 3664));
namespace\__storeI64($l6 + 3664, 0);
namespace\__storeI64($l6 + 3632, $l9);
$l9 = (namespace\__loadI64($l6 + 3672));
namespace\__storeI64($l6 + 3672, 0);
namespace\__storeI64($l6 + 3640, $l9);
namespace\__storeI64($l6 + 3600, (namespace\__loadI64($l6 + 3680)));
namespace\__storeI64($l6 + 3608, (namespace\__loadI64($l6 + 3688)));
namespace\__storeI64($l6 + 3616, (namespace\__loadI64($l6 + 3696)));
namespace\__storeI64($l6 + 3688, 0);
namespace\__storeI64($l6 + 3696, 0);
namespace\__storeI64($l6 + 3680, 0);
$l11 = (namespace\__loadI32($l0 + 4964));
$l17 = (namespace\__loadI64($l0 + 4768));
$l18 = ($l17 & 0xFFFFFFFF);
$l4 = ($l11 + $l18) & 0xFFFFFFFF;
if ((($l4 < $l11))) { goto B199; }
$l11 = ($l0 + 472) & 0xFFFFFFFF;
$l19 = (namespace\__loadI328U($l6 + 3649));
$l20 = (namespace\__loadI328U($l6 + 3648));
F703::run(($l6 + 104) & 0xFFFFFFFF, 0, $l3);
namespace\__storeI328($l6 + 329, $l12);
namespace\__storeI328($l6 + 328, $l7);
namespace\__storeI32($l6 + 316, $l10);
namespace\__storeI32($l6 + 312, $l4);
namespace\__storeI328($l6 + 331, $l19);
namespace\__storeI328($l6 + 330, $l15);
namespace\__storeI64($l6 + 320, -1);
namespace\__storeI64($l6 + 216, (namespace\__loadI64($l6 + 3728)));
namespace\__storeI64($l6 + 224, (namespace\__loadI64($l6 + 3736)));
namespace\__storeI64($l6 + 232, (namespace\__loadI64($l6 + 3744)));
namespace\__storeI64($l6 + 240, (namespace\__loadI64($l6 + 3704)));
namespace\__storeI64($l6 + 248, (namespace\__loadI64($l6 + 3712)));
namespace\__storeI64($l6 + 256, (namespace\__loadI64($l6 + 3720)));
namespace\__storeI328($l6 + 333, $l20);
namespace\__storeI328($l6 + 332, $l13);
namespace\__storeI64($l6 + 280, (namespace\__loadI64($l6 + 3640)));
namespace\__storeI64($l6 + 272, (namespace\__loadI64($l6 + 3632)));
namespace\__storeI64($l6 + 264, (namespace\__loadI64($l6 + 3624)));
namespace\__storeI64($l6 + 288, (namespace\__loadI64($l6 + 3600)));
namespace\__storeI64($l6 + 296, (namespace\__loadI64($l6 + 3608)));
namespace\__storeI64($l6 + 304, (namespace\__loadI64($l6 + 3616)));
$t67 = namespace\f69(($l0 + 4760) & 0xFFFFFFFF, 232, 2081889827);
namespace\__copy($__bloodpdfEngineM, $t67, ($l6 + 104) & 0xFFFFFFFF, 232);
namespace\__copy($__bloodpdfEngineM, ($l6 + 448) & 0xFFFFFFFF, ($l6 + 10112) & 0xFFFFFFFF, 3152);
F130::run(($l6 + 448) & 0xFFFFFFFF);
namespace\f888(($l6 + 10112) & 0xFFFFFFFF);
namespace\__storeI328($l6 + 3559, 0);
namespace\__storeI328($l6 + 3587, 0);
if ((((namespace\__loadI328U($l6 + 3507)) !== 2))) { goto B254; }
namespace\__storeI328($l6 + 3507, 0);
B254:
$l10 = (F134::run($l11, ($l6 + 448) & 0xFFFFFFFF));
$l9 = (namespace\__loadI64($l0 + 2432));
$l21 = $l2;
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B262; }
$l11 = (namespace\__loadI32($l0 + 2424));
if ((((namespace\__loadI64($l0 + 2440)) !== 0))) { goto B270; }
namespace\__store24($l6 + 13264, 0, $l9, $l11);
namespace\f579(($l6 + 13264) & 0xFFFFFFFF, $l9, $l9, 2081889827);
$l11 = (namespace\__loadI32($l6 + 13264));
$l9 = (namespace\__loadI64($l6 + 13272));
namespace\__store24($l0 + 2424, (namespace\__loadI64($l6 + 13280)), $l9, $l11);
B270:
namespace\__storeI32((($l11 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
$l11 = 4294967295;
$l14 = (namespace\__loadI64($l0 + 2648));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B291; }
$l11 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
B291:
$l15 = ($l0 + 2496) & 0xFFFFFFFF;
$l13 = 4294967295;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 4294967295))) { goto B314; }
$l9 = $l11;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B310; }
$t85 = namespace\__loadI32($l0 + 2640);
$l12 = (($l11 * 28) & 0xFFFFFFFF);
$t87 = ((namespace\__loadI328U((($t85 + $l12) & 0xFFFFFFFF) + 26)) + 4294967295) & 0xFFFFFFFF;
if ($t87 === 0) { goto B320; } elseif ($t87 === 1) { goto B321; } else { goto B304; }
B321:
F526::run(($l6 + 24) & 0xFFFFFFFF, $l15, $l11);
namespace\__storeI64($l6 + 13280, (namespace\__loadI64($l6 + 40)));
namespace\__storeI64($l6 + 13272, (namespace\__loadI64($l6 + 32)));
namespace\__storeI64($l6 + 13264, (namespace\__loadI64($l6 + 24)));
namespace\f65($l6, ($l6 + 13264) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l6 + 16));
namespace\__storeI64($l6 + 13336, $l14);
$l8 = (namespace\__loadI64($l6 + 8));
namespace\__storeI64($l6 + 13328, $l8);
namespace\__storeI64($l6 + 13320, (namespace\__loadI64($l6)));
if ((((namespace\__loadI64($l6 + 13280)) < 1))) { goto B344; }
namespace\f64(($l6 + 13264) & 0xFFFFFFFF);
B344:
$l8 = (($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $l8;
if ((($l14 < 1))) { goto B351; }
namespace\f64(($l6 + 13320) & 0xFFFFFFFF);
B351:
if ((($l8 === 0))) { goto B304; }
goto B312;
B320:
F906::run(($l6 + 48) & 0xFFFFFFFF, $l15, $l11);
$l14 = (namespace\__loadI64($l6 + 64));
namespace\__storeI64($l6 + 13312, $l14);
namespace\__storeI64($l6 + 13304, (namespace\__loadI64($l6 + 56)));
namespace\__storeI64($l6 + 13296, (namespace\__loadI64($l6 + 48)));
$l10 = (F1351::run(($l6 + 13296) & 0xFFFFFFFF));
if ((($l14 < 1))) { goto B370; }
namespace\f64(($l6 + 13296) & 0xFFFFFFFF);
B370:
if (($l10 & 1)) { goto B304; }
$l10 = 0;
$t104 = namespace\__loadI64($l0 + 2432);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t104 ^ \PHP_INT_MIN)))) { goto B378; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B378:
$t108 = namespace\__loadI64($l0 + 736);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t108 ^ \PHP_INT_MIN)))) { goto B309; }
$l10 = (namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l10 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3059));
$t112 = ($l10 + 4294967278) & 0xFFFFFFFF;
if ($t112 === 0) { goto B305; } elseif ($t112 === 1) { goto B312; } elseif ($t112 === 2) { goto B389; } else { goto B313; }
B389:
$l11 = 4294967295;
$l14 = (namespace\__loadI64($l0 + 2648));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { continue 1; }
$l11 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + $l12) & 0xFFFFFFFF) + 8));
continue 1;
B314:
$l11 = (($l13 === 4294967295)) ? $l2 : $l13;
goto B311;
B313:
if ((($l10 < 2))) { goto B305; }
B312:
$l11 = $l2;
B311:
$l10 = (namespace\__loadI328U($l0 + 5009));
namespace\__storeI328($l0 + 5009, 1);
$l12 = (namespace\__loadI32($l0 + 4988));
namespace\__storeI32($l0 + 4988, $l4);
$l15 = (namespace\__loadI32($l0 + 4984));
namespace\__storeI32($l0 + 4984, $l16);
$l13 = (namespace\__loadI32($l0 + 4980));
namespace\__storeI32($l0 + 4980, $l2);
$l16 = (namespace\__loadI32($l0 + 4972));
namespace\__storeI32($l0 + 4972, $l11);
$l22 = 1.0;
$l23 = 1.0;
$t123 = namespace\__loadF64($l0 + 4312);
$t124 = namespace\__loadF64($l0 + 4864);
$l24 = $t123 - $t124;
if ((($l24 < (1.0)))) { goto B431; }
$l23 = 1.0;
if ((($l24 != $l24))) { goto B431; }
$l23 = $l24;
if ((($l24 != (1.0)))) { goto B431; }
$l23 = 1.0;
B431:
$l24 = (namespace\__loadF64($l0 + 4320));
if ((($l24 < (1.0)))) { goto B445; }
if ((($l24 != $l24))) { goto B445; }
$l22 = $l24;
if ((($l24 != (1.0)))) { goto B445; }
$l22 = 1.0;
B445:
F508::run(($l6 + 336) & 0xFFFFFFFF, $l0, $l1, $l2, $l23, $l22, $l5, 0, 0.0);
$l23 = (namespace\__loadF64($l6 + 344));
$l24 = (namespace\__loadF64($l6 + 336));
if ((((\abs($l24)) > (0.001)))) { goto B461; }
if (((((int)(((\abs($l23)) > (0.001)))) === 0))) { goto B460; }
B461:
F580::run($l0, ($l6 + 336) & 0xFFFFFFFF, -$l24, -$l23);
B460:
if (((($l7 & 255) === 0))) { goto B471; }
$l7 = ($l0 + 3024) & 0xFFFFFFFF;
$t137 = namespace\__loadI32($l0 + 4352);
$l9 = (namespace\__loadI64($l0 + 4360));
$l23 = (F1963::run(($l6 + 336) & 0xFFFFFFFF, $l7, (($l9 === 0)) ? 1299584 : $t137, $l9, 0));
if (((((int)(($l23 > (0.0)))) === 0))) { goto B471; }
$t141 = namespace\__loadI64($l0 + 3160);
$l11 = (namespace\__loadI32($l6 + 424));
if ((!(($l11 ^ \PHP_INT_MIN) < ($t141 ^ \PHP_INT_MIN)))) { goto B308; }
$l11 = ((namespace\__loadI32($l0 + 3152)) + ((($l11 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t145 = namespace\__loadF64($l11 + 72);
$t146 = namespace\__loadF64($l11 + 40);
$l24 = (namespace\__loadF64($l11 + 56));
$l22 = (namespace\__loadF64($l11 + 88));
$l23 = $t145 + (($t146 + ($l23 + $l24)) + $l22);
$t149 = namespace\__loadF64($l6 + 352);
if (((((int)(($l23 < $t149))) === 0))) { goto B471; }
$l25 = (namespace\__loadF64($l6 + 336));
$t152 = namespace\__loadI32($l0 + 4352);
$l9 = (namespace\__loadI64($l0 + 4360));
$l26 = (F1964::run(($l6 + 336) & 0xFFFFFFFF, $l7, ($l0 + 2776) & 0xFFFFFFFF, (($l9 === 0)) ? 1299584 : $t152, $l9, 0));
if (((((int)(($l26 < (1000000000000000.0)))) === 0))) { goto B501; }
$l24 = $l24 + ($l22 + $l25);
if (((((int)(($l26 > ($l24 + (0.01))))) === 0))) { goto B501; }
F582::run($l0, ($l6 + 336) & 0xFFFFFFFF, $l24 - $l26);
B501:
namespace\__storeF64($l6 + 352, $l23);
B471:
$l9 = (namespace\__loadI64($l0 + 2432));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B307; }
$l11 = (namespace\__loadI32($l0 + 2424));
if ((((namespace\__loadI64($l0 + 2440)) !== 0))) { goto B522; }
namespace\__store24($l6 + 13264, 0, $l9, $l11);
namespace\f579(($l6 + 13264) & 0xFFFFFFFF, $l9, $l9, 2081889827);
$l11 = (namespace\__loadI32($l6 + 13264));
$l9 = (namespace\__loadI64($l6 + 13272));
namespace\__store24($l0 + 2424, (namespace\__loadI64($l6 + 13280)), $l9, $l11);
B522:
namespace\__storeI32((($l11 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
namespace\__storeI32($l0 + 4988, $l12);
namespace\__storeI32($l0 + 4984, $l15);
namespace\__storeI32($l0 + 4980, $l13);
namespace\__storeI32($l0 + 4972, $l16);
namespace\__storeI328($l0 + 5009, $l10);
$l9 = (namespace\__loadI64($l0 + 4768));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B306; }
$l11 = (namespace\__loadI32($l0 + 4760));
if ((((namespace\__loadI64($l0 + 4776)) !== 0))) { goto B553; }
namespace\__store24($l6 + 13264, 0, $l9, $l11);
F125::run(($l6 + 13264) & 0xFFFFFFFF, $l9, $l9, 2081889827);
$l11 = (namespace\__loadI32($l6 + 13264));
$l9 = (namespace\__loadI64($l6 + 13272));
namespace\__store24($l0 + 4760, (namespace\__loadI64($l6 + 13280)), $l9, $l11);
B553:
$l11 = ($l11 + ((($l18 * 232) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t173 = namespace\__loadI32((($l11 + 32) & 0xFFFFFFFF));
$t174 = namespace\__loadI64((($l11 + 40) & 0xFFFFFFFF));
$t175 = namespace\__loadI64((($l11 + 48) & 0xFFFFFFFF));
namespace\f442($t173, $t174, $t175);
namespace\__copy($__bloodpdfEngineM, $l11, ($l6 + 336) & 0xFFFFFFFF, 112);
$__bloodpdfEngineG0 = ($l6 + 13344) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
B310:
namespace\f48(496522081, 14);
namespace\__trap();
B309:
namespace\f48(496522081, 55);
namespace\__trap();
B308:
namespace\f48(1040944913, 254);
namespace\__trap();
B307:
namespace\f48(1040944913, 334);
namespace\__trap();
B306:
namespace\f48(1040944913, 361);
namespace\__trap();
B305:
$l13 = (($l13 === 4294967295)) ? $l11 : $l13;
B304:
$l11 = 4294967295;
$l14 = (namespace\__loadI64($l0 + 2648));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { continue 1; }
$l11 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + $l12) & 0xFFFFFFFF) + 8));
continue 1;
}
B262:
namespace\f48(1040944913, 134);
namespace\__trap();
B199:
namespace\f45(1040944913, 73);
namespace\__trap();
B135:
namespace\f48(1040944913, 44);
namespace\__trap();
B123:
namespace\f48(1040944913, 35);
namespace\__trap();
B110:
namespace\f48(1040944913, 6);
namespace\__trap();
B37:
namespace\f45(1557397861, 54);
namespace\__trap();
B36:
namespace\f48(1557397861, 23);
namespace\__trap();
}
}
