<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F121 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0.0;
$l38 = 0;
$l39 = 0;
$l40 = 0.0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0.0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0.0;
$l54 = 0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0.0;
$l58 = 0.0;
$l59 = 0.0;
$l60 = 0.0;
$l61 = 0;
$l62 = 0;
$l14 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
namespace\__storeI64($l14 + 432, 0);
namespace\__storeI64($l14 + 440, 0);
namespace\__storeI64($l14 + 448, 0);
if (($addr = $l1 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((($l2 <= 13))) { goto B64; }
$l17 = (namespace\__loadI64($l0 + 32));
$l18 = ($l2 + 4294967282) & 0xFFFFFFFF;
$l19 = $l18;
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B64; }
$l20 = $l4;
if ((($l4 <= (0.0)))) { goto B74; }
$l20 = (namespace\__fdiv((\floor((($l4 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
B74:
$l21 = 0;
$l22 = (namespace\__loadI32($l0 + 24));
$l23 = ($l22 + ((($l18 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t7 = namespace\__loadI3216U($l23 + 768);
$l24 = (F950::run($l4, $t7));
$l25 = ((int)(($l8 == (0.0)))) & ((int)((($l11 & 255) !== 1)));
if ((($l25 !== 1))) { goto B86; }
$l21 = (int)(((namespace\__loadI64((($l23 + 264) & 0xFFFFFFFF))) !== 0));
B86:
$l26 = (namespace\__loadI328U($l23 + 784));
$l27 = (namespace\__loadI64($l3 + 16));
$t13 = namespace\__loadI64($l3 + 8);
$l28 = (($l27 < -6917529027641081856)) ? (((($l27 >> 56) & 255)) & 31) : $t13;
$l29 = (F1303::run($l23, $l12));
if (((((((int)(($l9 == (0.0)))) & ($l29 ^ 4294967295)) & $l25) !== 1))) { goto B110; }
if ((($l28 === 0))) { goto B110; }
$l30 = (($l16 >> 13) & 2251799813685247);
$l31 = (namespace\__loadI64($l1 + 32));
if ((!(($l30 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B110; }
if ((namespace\__ltu64(8192, (namespace\__add64(($l16 & 8191), $l28))))) { goto B110; }
$t20 = namespace\__loadI32($l3);
$l32 = (($l27 < -6917529027641081856)) ? $l3 : $t20;
$l33 = ($l32 + 4294967295) & 0xFFFFFFFF;
$l34 = $l28;
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l34 !== 0))) { goto B132; }
$l35 = (namespace\__loadI64($l1 + 40));
$l36 = (namespace\__loadI32($l1 + 24));
$l37 = 0.0;
$l33 = namespace\__mul32((($l30 & 0xFFFFFFFF)), 24);
$l34 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l34 === 0))) { goto B129; }
if ((!(($l30 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B106; }
$t26 = namespace\__loadI64($l23 + 1384);
$l0 = (namespace\__loadI328U($l32));
$l19 = $l0;
if ((!(($l19 ^ \PHP_INT_MIN) < ($t26 ^ \PHP_INT_MIN)))) { goto B107; }
$t29 = namespace\__loadI32($l23 + 1376);
$l11 = ($l0 << (1 & 31)) & 0xFFFFFFFF;
$l0 = (namespace\__loadI3216U((($t29 + $l11) & 0xFFFFFFFF)));
if ((($l35 !== 0))) { goto B158; }
namespace\__store24($l14 + 456, 0, $l31, $l36);
F1308::run(($l14 + 456) & 0xFFFFFFFF, $l31, $l31, 4178815051);
$l36 = (namespace\__loadI32($l14 + 456));
$l31 = (namespace\__loadI64($l14 + 464));
$l35 = (namespace\__loadI64($l14 + 472));
namespace\__store24($l1 + 24, $l35, $l31, $l36);
B158:
F1309::run(($l36 + $l33) & 0xFFFFFFFF, $l0);
$t35 = namespace\__loadI64($l23 + 384);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t35 ^ \PHP_INT_MIN)))) { goto B108; }
$l34 = (\is_int($v64 = $l34 + -1) ? $v64 : namespace\__add64($l34, -1));
$l32 = ($l32 + 1) & 0xFFFFFFFF;
$t38 = namespace\__loadI3216U((((namespace\__loadI32($l23 + 376)) + $l11) & 0xFFFFFFFF));
$t39 = F1305::run($l23, $t38);
$l37 = $l37 + ($l8 + ($l24 * ((float)($t39 & 65535))));
continue 1;
}
B132:
$l38 = ($l33 + 1) & 0xFFFFFFFF;
$l36 = (namespace\__loadI328U($l38));
if (((((($l36 + 4294967169) & 0xFFFFFFFF) & 255) < 161))) { goto B110; }
$t42 = namespace\__loadI64($l23 + 1384);
if ((!(($l36 ^ \PHP_INT_MIN) < ($t42 ^ \PHP_INT_MIN)))) { goto B103; }
if ((((namespace\__loadI3216U((((namespace\__loadI32($l23 + 1376)) + (($l36 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 0))) { goto B110; }
$l39 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
if (((($l21 & ((int)((($l39 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))))) !== 1))) { goto B202; }
if (((F1310::run($l23, $l36)) & 1)) { goto B110; }
B202:
if ((($l35 === 0))) { goto B210; }
if (((($l26 & 1) === 0))) { goto B210; }
$l33 = ((namespace\__loadI328U($l33)) + 4294967264) & 0xFFFFFFFF;
if (((($l33 & 255) !== $l33))) { goto B104; }
$l35 = namespace\__add64((namespace\__mul64(($l33 & 255), 95)), (((($l36 + 4294967264) & 0xFFFFFFFF)) & 255));
$t54 = namespace\__loadI64($l23 + 1432);
if ((!(($l35 ^ \PHP_INT_MIN) < ($t54 ^ \PHP_INT_MIN)))) { goto B105; }
if (((namespace\__loadI3216U((((namespace\__loadI32($l23 + 1424)) + (((($l35 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))))) { goto B110; }
B210:
$l34 = (\is_int($v64 = $l34 + -1) ? $v64 : namespace\__add64($l34, -1));
$l33 = $l38;
$l35 = $l39;
continue 1;
}
B129:
$l34 = (namespace\__loadI64($l1 + 224));
$l19 = (\is_int($v64 = $l34 + $l28) ? $v64 : namespace\__add64($l34, $l28));
if (((($l19 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B109; }
namespace\__storeI64($l1 + 224, $l19);
$l36 = 0;
goto B63;
B110:
if (((((F1311::run($l3)) & 1) === 0))) { goto B102; }
F1312::run(($l14 + 408) & 0xFFFFFFFF, $l23, $l3, $l25, $l29);
$l4 = 0.0;
$l28 = (namespace\__loadI64($l14 + 416));
$l40 = 0.0;
if (((((int)(($l20 > (0.0)))) === 0))) { goto B251; }
$l40 = namespace\__fdiv(($l9 * (1000.0)), $l20);
$l4 = namespace\__fdiv(($l8 * (1000.0)), $l20);
B251:
$l23 = 0;
$l34 = 0;
$l11 = (int)(($l28 === 0));
if (($l11)) { goto B259; }
namespace\f73(($l14 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, $l28, 0, 4178815051);
$l23 = (namespace\__loadI32($l14 + 24));
$l34 = (namespace\__loadI64($l14 + 40));
B259:
namespace\__store24($l14 + 384, $l34, 0, $l23);
namespace\__storeI64($l14 + 352, 0);
namespace\__storeI64($l14 + 360, 0);
namespace\__storeI64($l14 + 368, 0);
namespace\__storeI64($l14 + 328, 0);
namespace\__storeI64($l14 + 336, 0);
namespace\__storeI64($l14 + 344, 0);
$l38 = (namespace\__loadI32($l14 + 408));
$l41 = ($l11) ? 1299584 : $l38;
$l42 = ($l38 + 4294967268) & 0xFFFFFFFF;
$l21 = ($l38 + 28) & 0xFFFFFFFF;
$l43 = ($l38 + 50) & 0xFFFFFFFF;
$l44 = -(namespace\__f32($l4));
$l25 = (($l18 * 1624) & 0xFFFFFFFF);
$l22 = 0;
$l34 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l12 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0.0;
$l37 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l54 = $l12 & $l26;
$l29 = 0;
$l55 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l35 = ((($l28 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN))) ? $l34 : $l28;
$l23 = namespace\__mul32((($l34 & 0xFFFFFFFF)), 28);
$l36 = ($l21 + $l23) & 0xFFFFFFFF;
$l11 = ($l43 + $l23) & 0xFFFFFFFF;
$l23 = ($l38 + $l23) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l35 === $l34))) { goto B321; }
$l34 = (\is_int($v64 = $l34 + 1) ? $v64 : namespace\__add64($l34, 1));
if ((((namespace\__loadI328U((($l23 + 22) & 0xFFFFFFFF))) === 0))) { goto B320; }
$l32 = ($l23 + 20) & 0xFFFFFFFF;
if (((namespace\__loadI3216U($l32)))) { goto B330; }
$t74 = namespace\__loadI32($l23);
F1313::run($l0, $t74);
B330:
$l33 = (namespace\__loadI32($l23));
if ((($l33 === 0))) { goto B338; }
if ((($l33 === 57344))) { goto B338; }
$t78 = namespace\__loadI64($l0 + 32);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t78 ^ \PHP_INT_MIN)))) { goto B300; }
$t81 = F117::run(((namespace\__loadI32($l0 + 24)) + $l25) & 0xFFFFFFFF, 65535, $l33, 65535);
F1227::run($l1, $t81);
namespace\__storeF32((namespace\f69(($l14 + 384) & 0xFFFFFFFF, 4, 4178815051)), $l44);
if ((($l4 == (0.0)))) { goto B338; }
$l22 = 1;
B338:
$l32 = (namespace\__loadI3216U($l32));
if ((($l32 === 65535))) { goto B357; }
$t86 = namespace\__loadI64($l0 + 32);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t86 ^ \PHP_INT_MIN)))) { goto B301; }
$l32 = (F117::run(((namespace\__loadI32($l0 + 24)) + $l25) & 0xFFFFFFFF, $l32, 0, 65535));
$l56 = (namespace\__loadF32((($l23 + 4) & 0xFFFFFFFF)));
namespace\__storeF32((namespace\f69(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051)), namespace\__f32(($l20 * (namespace\__fdiv(($l53 + $l56), (1000.0))))));
$l56 = (namespace\__loadF32((($l23 + 8) & 0xFFFFFFFF)));
namespace\__storeF32((namespace\f69(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051)), namespace\__f32(($l20 * (namespace\__fdiv($l56, (1000.0))))));
namespace\__storeF32((namespace\f69(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051)), namespace\__f32((float)($l32 & 65535)));
B357:
$l36 = ($l36 + 28) & 0xFFFFFFFF;
$l11 = ($l11 + 28) & 0xFFFFFFFF;
$l23 = ($l23 + 28) & 0xFFFFFFFF;
continue 1;
}
B321:
namespace\__storeI328($l14 + 383, $l22);
if ((((namespace\__loadI64($l14 + 424)) === 0))) { goto B386; }
namespace\f80($l38);
B386:
if (((($l12 & 1) === 0))) { goto B101; }
$t98 = namespace\__loadI64($l0 + 32);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t98 ^ \PHP_INT_MIN)))) { goto B304; }
$t100 = namespace\__loadI32($l0 + 24);
$l23 = (namespace\__loadI32($l14 + 352));
$l34 = (namespace\__loadI64($l14 + 360));
$t103 = F1314::run(($t100 + ((($l18 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, ($l14 + 384) & 0xFFFFFFFF, $l49, $l48, $l47, $l46, $l45, $l55, (($l34 === 0)) ? 1299584 : $l23, $l34, $l29, 0.0, $l4, $l40, ($l14 + 383) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l14 + 368)) === 0))) === 0))) { goto B100; }
goto B99;
B320:
$l57 = 0.0;
if (((($l54 & 1) === 0))) { goto B409; }
if (((namespace\__s32((namespace\__s8_32($l51 & 255))) > namespace\__s32(4294967295)))) { goto B412; }
$t108 = namespace\__loadI328S($l23 + 27);
if (((($t108 >= 0x80000000 ? $t108 - 0x100000000 : $t108) > namespace\__s32(4294967295)))) { goto B412; }
if (((F1315::run($l50)) & 1)) { goto B418; }
if (((((F1315::run((namespace\__loadI32($l23)))) & 1) === 0))) { goto B412; }
B418:
$t115 = namespace\__loadI64($l0 + 32);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t115 ^ \PHP_INT_MIN)))) { goto B302; }
$t117 = namespace\__loadI32($l0 + 24);
$t118 = namespace\__loadI3216U($l23 + 20);
$l57 = (F1316::run(($t117 + $l25) & 0xFFFFFFFF, $t118, $l52));
goto B409;
B412:
$t120 = namespace\__loadI64($l0 + 32);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t120 ^ \PHP_INT_MIN)))) { goto B303; }
$t122 = namespace\__loadI32($l0 + 24);
$t123 = namespace\__loadI3216U($l23 + 20);
$l57 = (F1316::run(($t122 + $l25) & 0xFFFFFFFF, $l52, $t123));
B409:
$l27 = ((($l34 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l28 : $l34;
$l35 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l35 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B450; }
if ((((namespace\__loadI328U($l11)) === 1))) { goto B449; }
$l27 = $l35;
B450:
$t128 = namespace\__loadI64($l0 + 32);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t128 ^ \PHP_INT_MIN)))) { goto B446; }
$l11 = (namespace\__loadI328S($l23 + 27));
$l33 = ((namespace\__loadI32($l0 + 24)) + $l25) & 0xFFFFFFFF;
$t132 = namespace\__loadI3216U($l23 + 20);
$l32 = (F733::run($l33, $t132)) & 65535;
$l58 = (float)$l32;
$l54 = (namespace\__loadI32($l23));
if ((($l54 === 0))) { goto B472; }
if ((($l54 === 57344))) { goto B472; }
namespace\__storeI328($l14 + 383, $l22);
$l59 = $l57;
if (((($l12 & 1) === 0))) { goto B469; }
$l59 = (float)($l45 >= 0x80000000 ? $l45 - 0x100000000 : $l45);
$l32 = 0;
if (((((((int)(($l57 == (0.0)))) | $l47) & 1) === 0))) { goto B471; }
$l60 = $l57;
goto B470;
B472:
$l53 = $l53 + $l57;
$l54 = (namespace\__loadI3216U($l23 + 20));
if ((($l54 === 65535))) { goto B491; }
$l33 = (F117::run($l33, $l54, 0, 65535));
namespace\__storeF32((namespace\f69(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051)), namespace\__f32(($l20 * (namespace\__fdiv($l53, (1000.0))))));
namespace\__storeI32((namespace\f69(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051)), 0);
namespace\__storeF32((namespace\f69(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051)), namespace\__f32((float)($l33 & 65535)));
B491:
if (((($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11) > namespace\__s32(4294967295)))) { goto B509; }
$l11 = ($l42 + (namespace\__mul32((($l27 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l35 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l34 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B508; }
$l36 = (namespace\__loadI32($l11));
if ((($l36 === 0))) { goto B518; }
if ((($l36 === 57344))) { goto B518; }
namespace\__storeI32((namespace\f69(($l14 + 328) & 0xFFFFFFFF, 4, 4178815051)), $l36);
B518:
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : namespace\__add64($l35, -1));
$l11 = ($l11 + 4294967268) & 0xFFFFFFFF;
continue 1;
}
B509:
$l35 = $l34;
if (((($l12 & 1) === 0))) { goto B507; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l35 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B508; }
$l11 = (namespace\__loadI32($l36));
if ((($l11 === 0))) { goto B540; }
if ((($l11 === 57344))) { goto B540; }
namespace\__storeI32((namespace\f69(($l14 + 352) & 0xFFFFFFFF, 4, 4178815051)), $l11);
B540:
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
$l36 = ($l36 + 28) & 0xFFFFFFFF;
continue 1;
}
B508:
F1317::run($l0, $l19, $l41, $l28, $l34, $l27, $l53, $l58, $l20, ($l14 + 432) & 0xFFFFFFFF);
if (((($l12 & 1) === 0))) { goto B506; }
$l29 = (namespace\__loadI328U($l23 + 25)) | $l29;
$l55 = $l55 + ($l4 + ($l57 + $l58));
$l34 = (namespace\__loadI64($l0 + 32));
goto B505;
B507:
F1317::run($l0, $l19, $l41, $l28, $l34, $l27, $l53, $l58, $l20, ($l14 + 432) & 0xFFFFFFFF);
B506:
$l34 = (namespace\__loadI64($l0 + 32));
if ((($l32 === 0))) { goto B505; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B307; }
$t163 = namespace\__loadI32($l0 + 24);
$l59 = (F291::run($l58));
$t165 = F117::run(($t163 + $l25) & 0xFFFFFFFF, 65535, 0, (($l59 > (65535.0))) ? 65535 : ((($l59 >= (0.0))) ? (namespace\__sat_u32($l59)) : 0));
F1227::run($l1, $t165);
namespace\__storeI32((namespace\f69(($l14 + 384) & 0xFFFFFFFF, 4, 4178815051)), 0);
B505:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B306; }
$l53 = $l53 + ($l4 + $l58);
$t168 = namespace\__loadI32($l0 + 24);
$t169 = namespace\__loadI3216U($l23 + 20);
$t170 = F1305::run(($t168 + $l25) & 0xFFFFFFFF, $t169);
$l37 = ($l37 + ($l20 * (namespace\__fdiv($l57, (1000.0))))) + ($l8 + ($l24 * ((float)($t170 & 65535))));
$l50 = (namespace\__loadI32($l23));
$l51 = (namespace\__loadI328U($l23 + 27));
$l52 = (namespace\__loadI3216U($l23 + 20));
$l34 = $l27;
$l54 = $l26;
continue 2;
B471:
$t174 = F291::run(($l55 + $l59) + $l57);
$t175 = namespace\__loadI328U($l23 + 23);
$l32 = ((int)(((((namespace\__sat_s32($t174)) + 4294901762) & 0xFFFFFFFF) < 4294901763))) | $t175;
$l22 = $l32 & 1;
$l55 = ($l22) ? $l55 : ($l55 + $l57);
$l60 = ($l22) ? $l57 : (0.0);
$l32 = $l32 ^ 1;
B470:
$t176 = namespace\__loadI32($l14 + 352);
$l35 = (namespace\__loadI64($l14 + 360));
$l22 = (int)(($l35 === 0));
$l60 = (F1314::run($l33, $l1, ($l14 + 384) & 0xFFFFFFFF, $l49, $l48, $l47, $l46, $l45, $l55, ($l22) ? 1299584 : $t176, $l35, $l29, $l60, $l4, $l40, ($l14 + 383) & 0xFFFFFFFF));
$l55 = $l55 + $l59;
$l59 = $l60 - ($l55 - $l57);
$l55 = $l57 + ($l60 - $l55);
$l32 = $l32 & 1;
if (($l22)) { goto B616; }
namespace\__storeI64($l14 + 360, 0);
B616:
$l59 = ($l32) ? $l59 : $l55;
$l54 = (namespace\__loadI32($l23));
B469:
$l49 = (namespace\__loadI3216U($l23 + 20));
if ((($l49 === 0))) { goto B626; }
$l48 = $l54;
goto B625;
B626:
F1313::run($l0, $l54);
$l48 = (namespace\__loadI32($l23));
$l49 = (namespace\__loadI3216U($l23 + 20));
B625:
$l53 = $l53 + $l59;
$l47 = (namespace\__loadI328U($l23 + 23));
$l35 = $l34;
if (((($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11) >= namespace\__s32(0)))) { goto B646; }
$l11 = (namespace\__loadI32($l14 + 328));
$l17 = (namespace\__loadI64($l14 + 336));
$l35 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l35 === 0))) { goto B654; }
$l36 = (namespace\__loadI32($l11));
namespace\__storeI32((namespace\f69(($l14 + 352) & 0xFFFFFFFF, 4, 4178815051)), $l36);
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : namespace\__add64($l35, -1));
$l11 = ($l11 + 4) & 0xFFFFFFFF;
continue 1;
}
B654:
if ((($l17 === 0))) { goto B668; }
namespace\__storeI64($l14 + 336, 0);
B668:
$l11 = ($l42 + (namespace\__mul32((($l27 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l35 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l34 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B645; }
$l36 = (namespace\__loadI32($l11));
if ((($l36 === 0))) { goto B679; }
if ((($l36 === 57344))) { goto B679; }
namespace\__storeI32((namespace\f69(($l14 + 352) & 0xFFFFFFFF, 4, 4178815051)), $l36);
B679:
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : namespace\__add64($l35, -1));
$l11 = ($l11 + 4294967268) & 0xFFFFFFFF;
continue 1;
}
B646:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l35 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B696; }
$l46 = 0;
goto B644;
B696:
$l11 = (namespace\__loadI32($l36));
if ((($l11 === 0))) { goto B702; }
if ((($l11 === 57344))) { goto B702; }
namespace\__storeI32((namespace\f69(($l14 + 352) & 0xFFFFFFFF, 4, 4178815051)), $l11);
B702:
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
$l36 = ($l36 + 28) & 0xFFFFFFFF;
continue 1;
}
B645:
$l46 = ((int)(($l27 !== $l28))) | ($l47 ^ 1);
B644:
F1317::run($l0, $l19, $l41, $l28, $l34, $l27, $l53, $l58, $l20, ($l14 + 432) & 0xFFFFFFFF);
$t203 = namespace\__loadI64($l0 + 32);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t203 ^ \PHP_INT_MIN)))) { goto B305; }
$t205 = namespace\__loadI328U($l23 + 23);
$l53 = $l53 + (($l4 + $l58) + (($t205) ? $l40 : (0.0)));
$t206 = namespace\__loadI32($l0 + 24);
$t207 = namespace\__loadI3216U($l23 + 20);
$t208 = F1305::run(($t206 + $l25) & 0xFFFFFFFF, $t207);
$t209 = namespace\__loadI328U($l23 + 23);
$l37 = ($l37 + ($l20 * (namespace\__fdiv($l57, (1000.0))))) + (($l8 + ($l24 * ((float)($t208 & 65535)))) + (($t209) ? $l9 : (0.0)));
$l45 = namespace\__sat_s32($l58);
$l50 = (namespace\__loadI32($l23));
$l51 = (namespace\__loadI328U($l23 + 27));
$l52 = (namespace\__loadI3216U($l23 + 20));
$l12 = 1;
$l22 = (namespace\__loadI328U($l14 + 383));
$l34 = $l27;
continue 3;
B449:
$l11 = ($l11 + 28) & 0xFFFFFFFF;
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
continue 1;
}
B446:
break;
}
break;
}
namespace\f48(2089407525, 581);
namespace\__trap();
B307:
namespace\f48(2089407525, 767);
namespace\__trap();
B306:
namespace\f48(2089407525, 798);
namespace\__trap();
B305:
namespace\f48(2089407525, 1123);
namespace\__trap();
B304:
namespace\f48(2089407525, 1171);
namespace\__trap();
B303:
namespace\f48(2089407525, 534);
namespace\__trap();
B302:
namespace\f48(2089407525, 523);
namespace\__trap();
B301:
namespace\f48(2089407525, 441);
namespace\__trap();
B300:
namespace\f48(2089407525, 407);
namespace\__trap();
B109:
namespace\f45(2089407525, 272);
namespace\__trap();
B108:
namespace\f48(2089407525, 259);
namespace\__trap();
B107:
namespace\f48(2089407525, 239);
namespace\__trap();
B106:
namespace\f48(2089407525, 238);
namespace\__trap();
B105:
namespace\f48(2089407525, 210);
namespace\__trap();
B104:
namespace\f45(2089407525, 200);
namespace\__trap();
B103:
namespace\f48(2089407525, 153);
namespace\__trap();
B102:
$l58 = 0.0;
$l36 = (int)(($l8 != (0.0)));
$l11 = (int)((($l11 & 255) === 1));
$l4 = ($l20 * (85.33333333333333)) + (1.0E-9);
$l30 = 0;
$l32 = (int)(($l20 > (0.0)));
if ((($l32 === 0))) { goto B805; }
$l30 = namespace\__sat_s64((\floor((((namespace\__fdiv($l20, (0.75))) * (65536.0)) + (0.5)))));
B805:
$l11 = $l36 | $l11;
$l4 = \floor($l4);
if (((((int)(($l8 > (0.0)))) === 0))) { goto B813; }
$l58 = ((\floor(((namespace\__fdiv($l8, (0.75))) * (65536.0)))) * (1.1444091796875E-5)) - $l8;
B813:
$l51 = (namespace\__loadI3216U($l23 + 768));
$l54 = $l32 & $l11;
$l59 = $l4 * (0.01171875);
$l32 = (namespace\__loadI32($l3));
if ((($l20 <= (0.0)))) { goto B827; }
$t219 = namespace\__loadF64($l23 + 1096);
$t220 = namespace\__loadI328U($l23 + 1104);
if (((((((int)(($t219 != $l20))) | ($l54 ^ $t220)) & 1) === 0))) { goto B827; }
$l25 = ($l23 + 1048) & 0xFFFFFFFF;
namespace\f73(($l14 + 152) & 0xFFFFFFFF, 0, 0, 0, 8, 95, 0, 2746584727);
namespace\__storeI64($l14 + 536, 0);
namespace\__storeI32($l14 + 532, 0);
namespace\__storeI64($l14 + 544, (namespace\__loadI64($l14 + 168)));
namespace\__storeI6432($l14 + 528, (namespace\__loadI64($l14 + 152)));
namespace\f73(($l14 + 128) & 0xFFFFFFFF, 0, 0, 0, 4, 95, 0, 2746584727);
namespace\__storeI64($l14 + 512, 0);
namespace\__storeI32($l14 + 508, 0);
namespace\__storeI64($l14 + 520, (namespace\__loadI64($l14 + 144)));
namespace\__storeI6432($l14 + 504, (namespace\__loadI64($l14 + 128)));
$l34 = 32;
$l11 = 64;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l34 === 127))) { goto B851; }
$t227 = namespace\__loadI64($l23 + 408);
if ((!(($l34 ^ \PHP_INT_MIN) < ($t227 ^ \PHP_INT_MIN)))) { goto B824; }
$l36 = (namespace\__loadI3216U((((namespace\__loadI32($l23 + 400)) + $l11) & 0xFFFFFFFF)));
$l35 = (namespace\__loadI64($l23 + 384));
if ((($l54 === 0))) { goto B865; }
if ((!(($l34 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B825; }
$t235 = namespace\__loadI3216U((((namespace\__loadI32($l23 + 376)) + $l11) & 0xFFFFFFFF));
$l4 = (F1304::run($l23, $t235, $l59));
goto B864;
B865:
if ((!(($l34 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B826; }
$t239 = namespace\__loadI3216U((((namespace\__loadI32($l23 + 376)) + $l11) & 0xFFFFFFFF));
$l33 = (F1305::run($l23, $t239));
$t241 = namespace\__loadI3216U($l23 + 768);
$l4 = (namespace\__fdiv($l20, ((float)$t241))) * ((float)($l33 & 65535));
B864:
namespace\__storeF64((namespace\f69(($l14 + 528) & 0xFFFFFFFF, 8, 2746584727)), $l4);
namespace\__storeF32((namespace\f69(($l14 + 504) & 0xFFFFFFFF, 4, 2746584727)), namespace\__f32(((namespace\__fdiv(($l4 * (1000.0)), $l20)) - ((float)$l36))));
$l34 = (\is_int($v64 = $l34 + 1) ? $v64 : namespace\__add64($l34, 1));
$l11 = ($l11 + 2) & 0xFFFFFFFF;
continue 1;
}
B851:
namespace\__storeI64($l14 + 472, (namespace\__loadI64($l14 + 544)));
namespace\__storeI64($l14 + 464, (namespace\__loadI64($l14 + 536)));
namespace\__storeI64($l14 + 456, (namespace\__loadI64($l14 + 528)));
namespace\__storeI64($l14 + 480, (namespace\__loadI64($l14 + 504)));
namespace\__storeI64($l14 + 488, (namespace\__loadI64($l14 + 512)));
namespace\__storeI64($l14 + 496, (namespace\__loadI64($l14 + 520)));
F1318::run($l25);
namespace\__copy($__bloodpdfEngineM, $l25, ($l14 + 456) & 0xFFFFFFFF, 48);
namespace\__storeI328($l23 + 1104, $l54);
namespace\__storeF64($l23 + 1096, $l20);
B827:
$l11 = (int)(($l20 > (0.0)));
$l36 = (int)(($l27 < -6917529027641081856));
if (((((int)(($l20 > (0.0)))) === 0))) { goto B913; }
if (((($l26 & 1) === 0))) { goto B913; }
$l11 = (int)(((namespace\__loadI64((($l23 + 1432) & 0xFFFFFFFF))) !== 0));
B913:
$l60 = (float)$l51;
$l31 = $l51;
$l32 = ($l36) ? $l3 : $l32;
$l38 = (($l18 * 1624) & 0xFFFFFFFF);
$l33 = $l11 ^ 1;
$l45 = $l54 ^ 4294967295;
$l53 = 0.0;
$l39 = 0;
$l43 = 0;
$l25 = 0;
$l36 = 0;
$l35 = 0;
$l37 = 0.0;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = ($l22 + $l38) & 0xFFFFFFFF;
$l52 = $l25;
$l50 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l34 = $l35;
if ((!(($l34 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B963; }
$l22 = ($l32 + (($l34 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l23 = (namespace\__loadI328U($l22));
$l27 = $l23;
$l25 = ($l23 + 4294967264) & 0xFFFFFFFF;
$l36 = $l25 & 255;
if (($l33 | ((int)(($l36 > 94))))) { goto B962; }
if ((((int)(($l9 != (0.0)))) & ((int)(($l23 === 32))))) { goto B961; }
$l47 = $l52 & 255;
if (($l43 & ((int)(($l47 === 0))))) { goto B961; }
if (((($l29 & 1) === 0))) { goto B981; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B980; }
if (((F81::run($l18, $l23, $l12)) & 1)) { goto B961; }
B981:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B990; }
$t263 = namespace\__loadI64($l18 + 1384);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t263 ^ \PHP_INT_MIN)))) { goto B993; }
$l61 = $l25 & 255;
$t265 = namespace\__loadI32($l18 + 1376);
$l49 = ($l23 << (1 & 31)) & 0xFFFFFFFF;
$l41 = (namespace\__loadI3216U((($t265 + $l49) & 0xFFFFFFFF)));
$l25 = 0;
if ((((($l43 & $l26) & 1) === 0))) { goto B1005; }
$l25 = ($l47 + 4294967264) & 0xFFFFFFFF;
if (((($l25 & 255) !== $l25))) { goto B1003; }
$l35 = namespace\__add64((namespace\__mul64(($l25 & 255), 95)), $l61);
$t269 = namespace\__loadI64($l18 + 1432);
if ((!(($l35 ^ \PHP_INT_MIN) < ($t269 ^ \PHP_INT_MIN)))) { goto B1004; }
$l25 = (namespace\__loadI3216U((((namespace\__loadI32($l18 + 1424)) + (((($l35 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1005:
if (((($l41 & 65535) === 0))) { goto B961; }
$l47 = $l25 & 65535;
if ((($l47 === 32768))) { goto B961; }
if ((($l21 === 0))) { goto B1024; }
if (((F1310::run($l18, $l23)) & 1)) { goto B961; }
B1024:
if (((($l45 & ((int)(($l47 === 0)))) | $l11) & 1)) { goto B948; }
$l35 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l35 === 0))) === 0))) { goto B1036; }
$l11 = 1;
goto B948;
B1036:
F1228::run($l1, 0.0);
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : namespace\__add64($l35, -1));
continue 1;
}
B1004:
namespace\f48(2089407525, 1428);
namespace\__trap();
B1003:
namespace\f45(2089407525, 1434);
namespace\__trap();
B993:
namespace\f48(2089407525, 1418);
namespace\__trap();
B990:
namespace\f48(2089407525, 1408);
namespace\__trap();
B980:
namespace\f48(2089407525, 1404);
namespace\__trap();
B963:
$l36 = 0;
$l9 = 0.0;
if (((($l39 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN)))) { goto B1064; }
$l4 = \abs($l53);
if ((($l4 >= (0.0002)))) { goto B1067; }
if (((($l39 ^ \PHP_INT_MIN) < (32 ^ \PHP_INT_MIN)))) { goto B1064; }
if (((((int)(($l4 >= (0.00015)))) === 0))) { goto B1064; }
B1067:
$l8 = $l8 + (namespace\__fdiv($l53, (namespace\__u64tof($l39))));
B1064:
$l32 = 0;
goto B62;
B962:
if ((($l36 < 95))) { goto B961; }
F113::run(($l14 + 312) & 0xFFFFFFFF, $l3, $l34);
$l35 = (namespace\__loadI64($l14 + 320));
$l23 = (namespace\__loadI32($l14 + 312));
if (((F77::run($l23)) & 1)) { continue 1; }
if (((($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B960; }
namespace\f48(2089407525, 1655);
namespace\__trap();
B961:
namespace\__storeI32($l14 + 312, $l23);
$l35 = (\is_int($v64 = $l34 + 1) ? $v64 : namespace\__add64($l34, 1));
namespace\__storeI64($l14 + 320, $l35);
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B959; }
$t291 = namespace\__loadI64($l18 + 384);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t291 ^ \PHP_INT_MIN)))) { goto B958; }
$l36 = (namespace\__loadI3216U((((namespace\__loadI32($l18 + 376)) + (($l23 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (($l21 & ((int)((($l35 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))))) { goto B1107; }
$l25 = $l23;
goto B956;
B1107:
$l25 = $l23;
if (((((F1310::run($l18, $l23)) & 1) === 0))) { goto B956; }
goto B957;
B960:
$l25 = 0;
$l36 = (F74::run($l18, $l23));
if (($l21 & ((int)((($l35 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))))) { goto B957; }
goto B956;
B959:
namespace\f48(2089407525, 1641);
namespace\__trap();
B958:
namespace\f48(2089407525, 1641);
namespace\__trap();
B957:
F113::run(($l14 + 296) & 0xFFFFFFFF, $l3, $l35);
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B955; }
$l27 = (namespace\__loadI64($l14 + 304));
$l47 = (namespace\__loadI32($l14 + 296));
$t303 = F74::run($l18, $l47);
$l41 = (($l36 << (16 & 31)) & 0xFFFFFFFF) | ($t303 & 65535);
if ((!(($l27 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B1141; }
$l49 = ($l18 + 288) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l49)) === 0))) { goto B1141; }
F113::run(($l14 + 280) & 0xFFFFFFFF, $l3, $l27);
$l61 = (namespace\__loadI64($l14 + 288));
$l48 = (namespace\__loadI32($l14 + 280));
$l46 = (F74::run($l18, $l48));
$t310 = namespace\__loadI32($l18 + 280);
$l62 = (namespace\__loadI64($l49));
$l62 = (F970::run((($l62 === 0)) ? 1299584 : $t310, $l62, $l41, $l46));
if (((($l62 & 255) !== 1))) { goto B1141; }
$l36 = (((($l62 >> 16) & 281474976710655)) & 0xFFFFFFFF);
$l25 = ((int)(($l23 === 102))) & ((int)(($l47 === 102)));
if ((($l25 !== 1))) { goto B1163; }
if ((($l48 !== 105))) { goto B1163; }
$l41 = 0;
$l47 = 64259;
goto B950;
B1163:
if (((($l25 & ((int)(($l48 === 108)))) === 0))) { goto B1173; }
$l41 = 0;
$l47 = 64260;
goto B950;
B1173:
if (((($l61 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B954; }
if (((($l28 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B954; }
$t319 = namespace\__loadI328S($l22);
if (((($t319 >= 0x80000000 ? $t319 - 0x100000000 : $t319) <= namespace\__s32(4294967231)))) { goto B953; }
if ((($l61 === $l28))) { goto B1187; }
$t322 = namespace\__loadI328S((($l32 + (($l61 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t322 >= 0x80000000 ? $t322 - 0x100000000 : $t322) <= namespace\__s32(4294967231)))) { goto B952; }
B1187:
F710::run(($l14 + 88) & 0xFFFFFFFF, $l22, (\is_int($v64 = $l61 - $l34) ? $v64 : namespace\__sub64($l61, $l34)), 4178815051);
$t324 = namespace\__loadI32($l14 + 88);
$t325 = namespace\__loadI32($l14 + 92);
$t326 = namespace\__loadI64($l14 + 96);
$t327 = namespace\__loadI64($l14 + 104);
$l47 = (F116::run($l18, $t324, $t325, $t326, $t327)) | 1073741824;
$l41 = 0;
$l35 = $l61;
$l25 = 0;
goto B949;
B1141:
$t329 = namespace\__loadI32($l18 + 256);
$l34 = (namespace\__loadI64($l18 + 264));
F1319::run(($l14 + 72) & 0xFFFFFFFF, (($l34 === 0)) ? 1299584 : $t329, $l34, $l41);
if (((((namespace\__loadI64($l14 + 72)) & 255) !== 1))) { goto B956; }
$l36 = ((namespace\__loadI64($l14 + 80)) & 0xFFFFFFFF);
$l41 = 0;
$l47 = (F1320::run($l23, $l47));
$l35 = $l27;
$l25 = 0;
goto B949;
B956:
$l41 = 1;
if (((($l29 & 1) === 0))) { goto B1223; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B951; }
$t337 = F1055::run($l18, $l23, $l36, $l12);
$t338 = $l36 & 65535;
$l36 = $t337;
$l25 = (($t338 === ($l36 & 65535))) ? $l25 : 0;
B1223:
$l47 = $l23;
goto B949;
B955:
namespace\f48(2089407525, 1698);
namespace\__trap();
B954:
namespace\f48(2089407525, 1781);
namespace\__trap();
B953:
namespace\f52(2089407525, 1781);
namespace\__trap();
B952:
namespace\f52(2089407525, 1781);
namespace\__trap();
B951:
namespace\f48(2089407525, 1857);
namespace\__trap();
B950:
$l35 = $l61;
$l23 = 102;
$l25 = 0;
B949:
$l18 = $l36 & 65535;
if (($l18)) { goto B1255; }
F1313::run($l0, $l23);
B1255:
if ((((($l43 & $l26) & 1) === 0))) { goto B1278; }
$t341 = namespace\__loadI64($l0 + 32);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t341 ^ \PHP_INT_MIN)))) { goto B1277; }
$l22 = ((namespace\__loadI32($l0 + 24)) + $l38) & 0xFFFFFFFF;
$l43 = $l52 & 255;
if ((($l43 === 0))) { goto B1287; }
if ((($l25 === 0))) { goto B1287; }
$l49 = ($l22 + 1432) & 0xFFFFFFFF;
$l34 = (namespace\__loadI64($l49));
if ((($l34 === 0))) { goto B1287; }
$l43 = ($l43 + 4294967264) & 0xFFFFFFFF;
if (((($l43 & 255) !== $l43))) { goto B1276; }
$l52 = ($l25 + 4294967264) & 0xFFFFFFFF;
if (((($l52 & 255) !== $l52))) { goto B1275; }
$l27 = namespace\__add64((namespace\__mul64(($l43 & 255), 95)), ($l52 & 255));
if ((!(($l27 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B1274; }
$t351 = namespace\__loadI32($l22 + 1424);
$l52 = ((($l27 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$l43 = (namespace\__loadI3216U((($t351 + $l52) & 0xFFFFFFFF)));
if ((($l43 !== 32768))) { goto B1307; }
$l43 = (F1005::run($l22, $l50, $l36));
$l43 = (($l43 === 4294934528)) ? 0 : $l43;
$l50 = (namespace\__loadI32($l22 + 1424));
if ((((namespace\__loadI64($l22 + 1440)) !== 0))) { goto B1319; }
$l34 = (namespace\__loadI64($l49));
namespace\__store24($l14 + 456, 0, $l34, $l50);
F1321::run(($l14 + 456) & 0xFFFFFFFF, $l34, $l34);
$l50 = (namespace\__loadI32($l14 + 456));
$l34 = (namespace\__loadI64($l14 + 464));
namespace\__storeI64($l22 + 1440, (namespace\__loadI64($l14 + 472)));
namespace\__storeI64($l49, $l34);
namespace\__storeI32($l22 + 1428, 0);
namespace\__storeI32($l22 + 1424, $l50);
B1319:
namespace\__storeI3216((($l50 + $l52) & 0xFFFFFFFF), $l43);
B1307:
if (((($l43 & 65535) === 0))) { goto B1278; }
$t363 = namespace\__loadI3216U($l22 + 768);
$l4 = namespace\__fdiv((((float)namespace\__s32((namespace\__s16_32($l43 & 65535)))) * (1000.0)), ((float)$t363));
goto B1286;
B1287:
$l46 = ($l22 + 1456) & 0xFFFFFFFF;
$l34 = (namespace\__loadI64($l46));
if ((($l34 !== 0))) { goto B1348; }
$l4 = (F1316::run($l22, $l50, $l36));
goto B1286;
B1348:
$l27 = (namespace\__add64(((\is_int($v64 = $l50 * 97) ? $v64 : namespace\__mul64($l50, 97))), $l36)) & 255;
if ((!(($l27 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B1273; }
$l52 = ((($l27 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l49 = (($l50 << (16 & 31)) & 0xFFFFFFFF) | $l18;
if ((($l49 === 0))) { goto B1364; }
$l43 = ((namespace\__loadI32($l22 + 1448)) + $l52) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l43)) === $l49))) { goto B1363; }
B1364:
$l43 = (F1005::run($l22, $l50, $l36));
$l50 = (namespace\__loadI32($l22 + 1448));
if ((((namespace\__loadI64($l22 + 1464)) !== 0))) { goto B1378; }
$l34 = (namespace\__loadI64($l46));
namespace\__store24($l14 + 456, 0, $l34, $l50);
F1322::run(($l14 + 456) & 0xFFFFFFFF, $l34, $l34);
$l50 = (namespace\__loadI32($l14 + 456));
$l34 = (namespace\__loadI64($l14 + 464));
namespace\__storeI64($l22 + 1464, (namespace\__loadI64($l14 + 472)));
namespace\__storeI64($l46, $l34);
namespace\__storeI32($l22 + 1452, 0);
namespace\__storeI32($l22 + 1448, $l50);
B1378:
$l52 = ($l50 + $l52) & 0xFFFFFFFF;
namespace\__storeI32($l52 + 4, $l43);
namespace\__storeI32($l52, $l49);
goto B1362;
B1363:
$l43 = (namespace\__loadI32($l43 + 4));
B1362:
if ((($l43 === 0))) { goto B1278; }
$t382 = namespace\__loadI3216U($l22 + 768);
$l4 = namespace\__fdiv((((float)($l43 >= 0x80000000 ? $l43 - 0x100000000 : $l43)) * (1000.0)), ((float)$t382));
B1286:
if ((($l4 == (0.0)))) { goto B1278; }
if (($l11 & 1)) { goto B1414; }
$l34 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l34 === 0))) { goto B1414; }
F1228::run($l1, 0.0);
$l34 = (\is_int($v64 = $l34 + -1) ? $v64 : namespace\__add64($l34, -1));
continue 1;
}
B1414:
$l27 = (namespace\__loadI64($l1 + 232));
$l34 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
if (((($l27 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B1272; }
$t388 = F1323::run($l1, $l34);
F1324::run($l1, $l34, namespace\__f32($t388 + (namespace\__f32($l4))));
$l37 = $l37 + ($l20 * (namespace\__fdiv($l4, (1000.0))));
$l11 = 1;
B1278:
if ((($l25 === 0))) { goto B1439; }
if (($l18)) { goto B1438; }
B1439:
$l17 = (namespace\__loadI64($l0 + 32));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1271; }
$l22 = (namespace\__loadI32($l0 + 24));
$l18 = (F114::run(($l22 + $l38) & 0xFFFFFFFF, $l36, $l47));
goto B1437;
B1438:
$l17 = (namespace\__loadI64($l0 + 32));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1270; }
$l22 = (namespace\__loadI32($l0 + 24));
$l43 = ($l22 + $l38) & 0xFFFFFFFF;
$t398 = namespace\__loadI64($l43 + 1384);
$l34 = $l25;
if ((!(($l34 ^ \PHP_INT_MIN) < ($t398 ^ \PHP_INT_MIN)))) { goto B1269; }
$t400 = namespace\__loadI32($l43 + 1376);
$l52 = ($l25 << (1 & 31)) & 0xFFFFFFFF;
$l18 = (namespace\__loadI3216U((($t400 + $l52) & 0xFFFFFFFF)));
if (($l18)) { goto B1437; }
$l18 = (F114::run($l43, $l36, $l47));
if (($l18 & 65535)) { goto B1472; }
$l18 = 0;
goto B1437;
B1472:
$l27 = (namespace\__loadI64($l43 + 1384));
if ((!(($l34 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1268; }
$l50 = (namespace\__loadI32($l43 + 1376));
if ((((namespace\__loadI64($l43 + 1392)) !== 0))) { goto B1486; }
namespace\__store24($l14 + 456, 0, $l27, $l50);
F1325::run(($l14 + 456) & 0xFFFFFFFF, $l27, $l27, 4178815051);
$l50 = (namespace\__loadI32($l14 + 456));
$l34 = (namespace\__loadI64($l14 + 464));
namespace\__store24($l43 + 1376, (namespace\__loadI64($l14 + 472)), $l34, $l50);
B1486:
namespace\__storeI3216((($l50 + $l52) & 0xFFFFFFFF), $l18);
B1437:
F1227::run($l1, $l18);
$l39 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
if ((($l39 === 0))) { goto B1267; }
$l18 = $l11 & 1;
if ((($l18 === 0))) { goto B1511; }
F1228::run($l1, 0.0);
B1511:
if ((($l25 === 0))) { goto B1518; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1266; }
$l43 = ($l22 + $l38) & 0xFFFFFFFF;
$t417 = namespace\__loadI64($l43 + 408);
if ((!(($l25 ^ \PHP_INT_MIN) < ($t417 ^ \PHP_INT_MIN)))) { goto B1265; }
$l43 = (namespace\__loadI3216U((((namespace\__loadI32($l43 + 400)) + (($l25 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
goto B1517;
B1518:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1264; }
$l43 = (F733::run(($l22 + $l38) & 0xFFFFFFFF, $l36));
B1517:
$l4 = ($l41) ? ((($l23 === 32)) ? $l9 : (0.0)) : (0.0);
if ((($l54 === 0))) { goto B1543; }
$l55 = (float)($l43 & 65535);
$l57 = (F1304::run(($l22 + $l38) & 0xFFFFFFFF, $l36, $l59));
$l40 = $l57;
goto B1542;
B1543:
$t425 = F1305::run(($l22 + $l38) & 0xFFFFFFFF, $l36);
$l57 = $l24 * ((float)($t425 & 65535));
if (((((int)(($l20 > (0.0)))) === 0))) { goto B1541; }
if ((($l4 == (0.0)))) { goto B1541; }
$l55 = (float)($l43 & 65535);
$l40 = $l20 * (namespace\__fdiv($l55, (1000.0)));
B1542:
if (($l18)) { goto B1561; }
$l34 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l34 === 0))) { goto B1561; }
F1228::run($l1, 0.0);
$l34 = (\is_int($v64 = $l34 + -1) ? $v64 : namespace\__add64($l34, -1));
continue 1;
}
B1561:
$l34 = (namespace\__loadI64($l1 + 232));
$l27 = (\is_int($v64 = $l34 + -1) ? $v64 : namespace\__add64($l34, -1));
if (((($l34 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1263; }
F1324::run($l1, $l27, namespace\__f32(((namespace\__fdiv((($l4 + $l40) * (1000.0)), $l20)) - $l55)));
if (($l51)) { goto B1540; }
$l11 = 1;
goto B1538;
B1541:
if (($l51)) { goto B1539; }
goto B1538;
B1540:
$l11 = 1;
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1262; }
B1539:
$l23 = (F1305::run(($l22 + $l38) & 0xFFFFFFFF, $l36));
namespace\f20(($l14 + 48) & 0xFFFFFFFF, $l23 & 65535, 0, $l30, $l30 >> (63 & 63));
$t436 = namespace\__loadI64($l14 + 56);
$l34 = (namespace\__loadI64($l14 + 48));
if ((($t436 !== ($l34 >> (63 & 63))))) { goto B1261; }
$l53 = $l53 + ($l58 + ((((float)(namespace\__divs64($l34, $l31))) * (1.1444091796875E-5)) - (namespace\__fdiv(($l20 * ((float)($l23 & 65535))), $l60))));
B1538:
$l37 = $l37 + ($l4 + ($l8 + $l57));
$l43 = 1;
continue 2;
B1277:
namespace\f48(2089407525, 1887);
namespace\__trap();
B1276:
namespace\f45(1914018926, 18);
namespace\__trap();
B1275:
namespace\f45(1914018926, 23);
namespace\__trap();
B1274:
namespace\f48(1914018926, 27);
namespace\__trap();
B1273:
namespace\f48(1914018926, 99);
namespace\__trap();
B1272:
namespace\f45(2089407525, 1914);
namespace\__trap();
B1271:
namespace\f48(2089407525, 1992);
namespace\__trap();
B1270:
namespace\f48(2089407525, 1950);
namespace\__trap();
B1269:
namespace\f48(2089407525, 1950);
namespace\__trap();
B1268:
namespace\f48(2089407525, 1976);
namespace\__trap();
B1267:
namespace\f45(2089407525, 2001);
namespace\__trap();
B1266:
namespace\f48(2089407525, 2015);
namespace\__trap();
B1265:
namespace\f48(2089407525, 2015);
namespace\__trap();
B1264:
namespace\f48(2089407525, 2029);
namespace\__trap();
B1263:
namespace\f45(2089407525, 2111);
namespace\__trap();
B1262:
namespace\f48(2089407525, 2129);
namespace\__trap();
B1261:
namespace\f45(2089407525, 2135);
namespace\__trap();
B948:
if ((($l47 === 0))) { goto B1659; }
$l62 = (namespace\__loadI64($l1 + 232));
$l35 = (\is_int($v64 = $l62 + -1) ? $v64 : namespace\__add64($l62, -1));
if (((($l62 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B1658; }
$l22 = (namespace\__loadI3216U($l18 + 768));
$t443 = F1323::run($l1, $l35);
$l4 = namespace\__fdiv((((float)namespace\__s32((namespace\__s16_32($l25 & 65535)))) * (1000.0)), ((float)$l22));
F1324::run($l1, $l35, namespace\__f32($t443 + (namespace\__f32($l4))));
$l37 = $l37 + ($l20 * (namespace\__fdiv($l4, (1000.0))));
B1659:
F1227::run($l1, $l41);
if ((($l39 === -1))) { goto B940; }
if (((($l11 & 1) === 0))) { goto B1677; }
$l44 = 0.0;
if ((($l54 === 0))) { goto B1681; }
$t447 = namespace\__loadI64($l18 + 1080);
if ((!(($l61 ^ \PHP_INT_MIN) < ($t447 ^ \PHP_INT_MIN)))) { goto B939; }
$l44 = (namespace\__loadF32((((namespace\__loadI32($l18 + 1072)) + (($l36 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1681:
F1228::run($l1, $l44);
B1677:
if ((($l51 === 0))) { goto B1693; }
$t452 = namespace\__loadI64($l18 + 384);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t452 ^ \PHP_INT_MIN)))) { goto B938; }
$t455 = namespace\__loadI3216U((((namespace\__loadI32($l18 + 376)) + $l49) & 0xFFFFFFFF));
$l25 = (F1305::run($l18, $t455));
namespace\f20(($l14 + 112) & 0xFFFFFFFF, $l25 & 65535, 0, $l30, $l30 >> (63 & 63));
$t457 = namespace\__loadI64($l14 + 120);
$l35 = (namespace\__loadI64($l14 + 112));
if ((($t457 !== ($l35 >> (63 & 63))))) { goto B937; }
$l53 = $l53 + ($l58 + ((((float)(namespace\__divs64($l35, $l31))) * (1.1444091796875E-5)) - (namespace\__fdiv(($l20 * ((float)($l25 & 65535))), $l60))));
B1693:
$t460 = namespace\__loadI64($l18 + 1056);
if ((!(($l61 ^ \PHP_INT_MIN) < ($t460 ^ \PHP_INT_MIN)))) { goto B936; }
$t462 = namespace\__loadI64($l18 + 384);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t462 ^ \PHP_INT_MIN)))) { goto B935; }
$l39 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
$l35 = (\is_int($v64 = $l34 + 1) ? $v64 : namespace\__add64($l34, 1));
$t465 = namespace\__loadF64((((namespace\__loadI32($l18 + 1048)) + (($l36 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l37 = $l37 + ($l8 + $t465);
$l43 = 1;
$l50 = (namespace\__loadI3216U((((namespace\__loadI32($l18 + 376)) + (($l23 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l52 = $l23;
continue 1;
B1658:
break;
}
break;
}
namespace\f45(2089407525, 1492);
namespace\__trap();
B940:
namespace\f45(2089407525, 1521);
namespace\__trap();
B939:
namespace\f48(2089407525, 1530);
namespace\__trap();
B938:
namespace\f48(2089407525, 1546);
namespace\__trap();
B937:
namespace\f45(2089407525, 1556);
namespace\__trap();
B936:
namespace\f48(2089407525, 1585);
namespace\__trap();
B935:
namespace\f48(2089407525, 1593);
namespace\__trap();
B826:
namespace\f48(1373292363, 57);
namespace\__trap();
B825:
namespace\f48(1373292363, 46);
namespace\__trap();
B824:
namespace\f48(1373292363, 35);
namespace\__trap();
B101:
if ((((namespace\__loadI64($l14 + 368)) === 0))) { goto B99; }
$l23 = (namespace\__loadI32($l14 + 352));
B100:
namespace\f80($l23);
B99:
$l36 = ((namespace\__loadI32($l0 + 24)) + ((($l18 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l35 = (namespace\__loadI64($l0 + 32));
$l11 = (namespace\__loadI328U($l14 + 383));
$l34 = (namespace\__loadI64($l14 + 336));
$l0 = (namespace\__loadI32($l14 + 328));
$l23 = $l0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l34 === 0))) { goto B1785; }
if (((($l19 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B1784; }
namespace\f48(2089407525, 1198);
namespace\__trap();
B1785:
if ((((namespace\__loadI64($l14 + 344)) === 0))) { goto B1793; }
namespace\f80($l0);
B1793:
if (((($l11 & 1) === 0))) { goto B1802; }
$l34 = (namespace\__loadI64($l14 + 392));
$l0 = (namespace\__loadI32($l14 + 384));
$l23 = $l0;
goto B1801;
B1802:
if ((((namespace\__loadI64($l14 + 400)) === 0))) { goto B1799; }
$l0 = (namespace\__loadI32($l14 + 384));
goto B1800;
B1801:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l34 === 0))) { goto B1819; }
$t487 = namespace\__loadF32($l23);
F1228::run($l1, $t487);
$l34 = (\is_int($v64 = $l34 + -1) ? $v64 : namespace\__add64($l34, -1));
$l23 = ($l23 + 4) & 0xFFFFFFFF;
continue 1;
}
B1819:
if ((((namespace\__loadI64($l14 + 400)) === 0))) { goto B1799; }
B1800:
namespace\f80($l0);
B1799:
$l36 = (int)(((namespace\__loadI64($l14 + 440)) !== 0));
$l32 = 0;
$l9 = 0.0;
goto B62;
B1784:
$t491 = namespace\__loadI32($l23);
$t492 = F117::run($l36, 65535, $t491, 65535);
F1227::run($l1, $t492);
namespace\__storeF32((namespace\f69(($l14 + 384) & 0xFFFFFFFF, 4, 4178815051)), $l44);
$l11 = (($l4 != (0.0))) ? 1 : $l11;
$l34 = (\is_int($v64 = $l34 + -1) ? $v64 : namespace\__add64($l34, -1));
$l23 = ($l23 + 4) & 0xFFFFFFFF;
continue 1;
}
B64:
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t494 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = (($l2 < 14)) ? $l2 : 0;
if (((($l23 ^ \PHP_INT_MIN) < ($t494 ^ \PHP_INT_MIN)))) { goto B1854; }
namespace\f48(2089407525, 2218);
namespace\__trap();
B1854:
$l32 = 1;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI328((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l23) & 0xFFFFFFFF), 1);
$l37 = 0.0;
if ((($l9 != (0.0)))) { goto B1868; }
F1326::run(($l14 + 192) & 0xFFFFFFFF, $l23, $l3, $l4, $l8);
if (($addr = $l14 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B1868; }
$l36 = 0;
if (($addr = $l14 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l37 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l20 = $l4;
$l11 = 0;
goto B62;
B1868:
$l34 = (namespace\__loadI64($l3 + 16));
$t502 = namespace\__loadI64($l3 + 8);
$l19 = (($l34 < -6917529027641081856)) ? (((($l34 >> 56) & 255)) & 31) : $t502;
$l11 = (((($l23 + 4294967295) & 0xFFFFFFFF) < 13)) ? $l23 : 0;
$t503 = namespace\__loadI64($l0 + 32);
$l36 = ((int)(($l23 > 11))) | ((int)(($t503 === 0)));
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l34 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B1894; }
$l36 = 0;
$l20 = $l4;
goto B63;
B1894:
F113::run(($l14 + 264) & 0xFFFFFFFF, $l3, $l34);
$l34 = (namespace\__loadI64($l14 + 272));
$l23 = (namespace\__loadI32($l14 + 264));
if (((F77::run($l23)) & 1)) { continue 1; }
if (($l36 | ((int)(($l23 < 128))))) { goto B1909; }
F1327::run(($l14 + 176) & 0xFFFFFFFF, $l23);
if ((((namespace\__loadI648U($l14 + 176)) !== 0))) { goto B1909; }
F1313::run($l0, $l23);
B1909:
$t512 = F1306::run($l11, $l23);
$l20 = $l37 + ($l8 + ($l4 * (namespace\__fdiv(((float)($t512 & 65535)), (1000.0)))));
$l37 = (($l23 === 32)) ? ($l9 + $l20) : $l20;
continue 1;
}
B63:
$l32 = 0;
$l11 = 0;
B62:
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l34 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l19 = namespace\__sub64($l34, ($l16 & 4294967295));
if (((($l34 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B1929; }
$t515 = F1229::run($l1, $l8, $l9);
namespace\__storeI3216($l14 + 262, (F100::run($l1, namespace\__f32($l20), $l5, $l2, $t515, ((($l36) ? 4 : 0) | ($l10 & 1)) | (($l36) ? 8 : 0), 0.0, $l13)));
namespace\__storeI6416($l14 + 260, $l19);
namespace\__storeI32($l14 + 252, ($l11 & 1) ? $l15 : 4294967295);
namespace\__storeI32($l14 + 248, ($l16 & 0xFFFFFFFF));
namespace\__storeF32($l14 + 244, namespace\__f32($l37));
namespace\__storeF32($l14 + 240, namespace\__f32($l6));
namespace\__storeF64($l14 + 232, $l7);
namespace\__storeI32($l14 + 256, 0);
$l11 = (F1225::run($l1, ($l14 + 232) & 0xFFFFFFFF));
if ((($l2 < 14))) { goto B1948; }
if (((((namespace\__loadI328U($l1 + 242)) & 1) === 0))) { goto B1927; }
B1948:
if ((($l32 === 0))) { goto B1955; }
F122::run($l1, $l11, $l3);
goto B1927;
B1955:
$l34 = (namespace\__loadI64($l3 + 16));
$t523 = namespace\__loadI64($l3 + 8);
$l23 = (int)(($l34 < -6917529027641081856));
$l19 = ($l23) ? (((($l34 >> 56) & 255)) & 31) : $t523;
$l34 = $l19;
$t524 = namespace\__loadI32($l3);
$l32 = ($l23) ? $l3 : $t524;
$l23 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l34 === 0))) { goto B1972; }
$l34 = (\is_int($v64 = $l34 + -1) ? $v64 : namespace\__add64($l34, -1));
$l0 = (namespace\__loadI328U($l23));
$l23 = ($l23 + 1) & 0xFFFFFFFF;
if ((($l0 <= 193))) { continue 1; }
break;
}
namespace\f93(($l14 + 552) & 0xFFFFFFFF, $l19);
namespace\__storeI64($l14 + 472, 0);
namespace\__storeI64($l14 + 464, $l19);
namespace\__storeI32($l14 + 456, $l32);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = (F728::run(($l14 + 456) & 0xFFFFFFFF));
if ((($l23 === 1114112))) { goto B1971; }
if (((F77::run($l23)) & 1)) { continue 1; }
F1070::run(($l14 + 552) & 0xFFFFFFFF, $l23);
continue 1;
}
B1972:
$l34 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l14 + 472, $l34);
namespace\__storeI64($l14 + 464, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l14 + 456, (namespace\__loadI64($l3)));
if ((($l34 > 0))) { goto B2010; }
if ((($l34 !== -5764607523034234880))) { goto B2009; }
B2010:
namespace\f115(($l14 + 456) & 0xFFFFFFFF);
$l34 = (namespace\__loadI64($l14 + 472));
B2009:
$l19 = (namespace\__loadI64($l14 + 464));
$l23 = (namespace\__loadI32($l14 + 460));
$l3 = (namespace\__loadI32($l14 + 456));
goto B1970;
B1971:
F734::run($l14, ($l14 + 552) & 0xFFFFFFFF);
$l34 = (namespace\__loadI64($l14 + 16));
$l19 = (namespace\__loadI64($l14 + 8));
$l23 = (namespace\__loadI32($l14 + 4));
$l3 = (namespace\__loadI32($l14));
B1970:
namespace\__storeI32($l14 + 208, $l3);
namespace\__storeI32($l14 + 212, $l23);
namespace\__storeI64($l14 + 216, $l19);
namespace\__storeI64($l14 + 224, $l34);
F122::run($l1, $l11, ($l14 + 208) & 0xFFFFFFFF);
if ((($l34 > 0))) { goto B1928; }
goto B1927;
B1929:
namespace\f45(2089407525, 2328);
namespace\__trap();
B1928:
namespace\f64(($l14 + 208) & 0xFFFFFFFF);
B1927:
if ((($l36 === 0))) { goto B2054; }
$l23 = (namespace\__loadI32($l14 + 432));
$l34 = (namespace\__loadI64($l14 + 440));
F1230::run($l1, $l11, (($l34 === 0)) ? 1299584 : $l23, $l34);
if (((((int)(((namespace\__loadI64($l14 + 448)) === 0))) === 0))) { goto B2053; }
goto B2052;
B2054:
if (($addr = $l14 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B2052; }
$l23 = (namespace\__loadI32($l14 + 432));
B2053:
namespace\f80($l23);
B2052:
$__bloodpdfEngineG0 = ($l14 + 576) & 0xFFFFFFFF;
return $l11;
}
}
