<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1986 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l7 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = sqrt(((($l3 * $l3) + ($l4 * $l4)) * (0.5)));
$l9 = (namespace\__loadI328U($l0 + 490));
$t1 = namespace\__loadI64($l5 + 2432);
$l10 = $l2;
if ((!(($l10 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B19; }
if (((($l9 & 1) === 0))) { goto B24; }
F2468::run($l0, $l1, $l2, $l8, $l5);
goto B18;
B24:
F2066::run(($l7 + 416) & 0xFFFFFFFF, ($l5 + 472) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI328U($l7 + 416)) === 0))) { goto B18; }
$l11 = (namespace\__loadI64($l7 + 440));
$l12 = (namespace\__loadI64($l7 + 432));
$l10 = $l12;
$l13 = (namespace\__loadI32($l7 + 424));
$l9 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 !== 0))) { goto B44; }
$l6 = $l6 & 1;
$l10 = $l12;
$l9 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B50; }
$l14 = (namespace\__loadI64((($l9 + 16) & 0xFFFFFFFF)));
$t12 = namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l14 < -6917529027641081856));
$l14 = ($l15) ? (((($l14 >> 56) & 255)) & 31) : $t12;
if ((($l14 !== 5))) { goto B57; }
$t14 = namespace\__loadI32($l9);
if (((namespace\f21(($l15) ? $l9 : $t14, 1053613, 5)))) { goto B56; }
goto B55;
B57:
if ((($l6 === 0))) { goto B56; }
$l16 = (\is_int($v64 = $l14 + -7) ? $v64 : namespace\__add64($l14, -7));
if ((!((2 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B73; }
if ((($l14 !== 16))) { goto B56; }
$t20 = namespace\__loadI32($l9);
if (((namespace\f21(($l15) ? $l9 : $t20, 1054962, 16)))) { goto B56; }
goto B55;
B73:
$t23 = ($l16 & 0xFFFFFFFF);
if ($t23 === 0) { goto B86; } elseif ($t23 === 1) { goto B56; } elseif ($t23 === 2) { goto B85; } else { goto B86; }
B86:
$t24 = namespace\__loadI32($l9);
if (((namespace\f21(($l15) ? $l9 : $t24, 1049873, 7)))) { goto B56; }
goto B55;
B85:
$t27 = namespace\__loadI32($l9);
if ((((namespace\f21(($l15) ? $l9 : $t27, 1055346, 9)) === 0))) { goto B55; }
B56:
$t30 = namespace\__loadF64($l1 + 264);
F2469::run($l0, $l9, ($l9 + 24) & 0xFFFFFFFF, $l8, $t30);
B55:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l9 = ($l9 + 48) & 0xFFFFFFFF;
continue 1;
}
B50:
F304::run($l13, $l12, $l11);
goto B18;
B44:
$l14 = (namespace\__loadI64((($l9 + 16) & 0xFFFFFFFF)));
$t32 = namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l14 < -6917529027641081856));
if ((((($l15) ? (((($l14 >> 56) & 255)) & 31) : $t32) !== 5))) { goto B112; }
$t34 = namespace\__loadI32($l9);
if (((namespace\f21(($l15) ? $l9 : $t34, 1053613, 5)))) { goto B112; }
$t37 = namespace\__loadF64($l1 + 264);
F2469::run($l0, $l9, ($l9 + 24) & 0xFFFFFFFF, $l3, $t37);
B112:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l9 = ($l9 + 48) & 0xFFFFFFFF;
continue 1;
}
B19:
if (((($l9 & 1) === 0))) { goto B131; }
F2468::run($l0, $l1, $l2, $l8, $l5);
$t39 = namespace\__loadF64($l1 + 264);
F2470::run($l0, $l3, $l4, $t39);
goto B17;
B131:
$l17 = (namespace\__loadF64($l0 + 440));
F1897::run(($l7 + 360) & 0xFFFFFFFF, $l1, $l2, 1245968);
if ((((namespace\__loadI328U($l7 + 360)) === 0))) { goto B142; }
namespace\__storeI64($l7 + 408, (namespace\__loadI64($l7 + 384)));
namespace\__storeI64($l7 + 400, (namespace\__loadI64($l7 + 376)));
namespace\__storeI64($l7 + 392, (namespace\__loadI64($l7 + 368)));
$t46 = namespace\__loadF64($l1 + 264);
F2469::run($l0, 1245968, ($l7 + 392) & 0xFFFFFFFF, $l8, $t46);
if ((((namespace\__loadI64($l7 + 408)) <= 0))) { goto B142; }
namespace\f64(($l7 + 392) & 0xFFFFFFFF);
B142:
$t49 = namespace\__loadI64($l1 + 152);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t49 ^ \PHP_INT_MIN)))) { goto B159; }
$l9 = ((namespace\__loadI32($l1 + 144)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l9 + 26) & 0xFFFFFFFF))) !== 1))) { goto B159; }
$l15 = (namespace\__loadI32($l9 + 16));
if ((($l15 === 0))) { goto B159; }
$l16 = $l15;
$l10 = (namespace\__loadI6432U($l9 + 12));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B159; }
$t58 = namespace\__loadI64($l1 + 176);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t58 ^ \PHP_INT_MIN)))) { goto B159; }
F2144::run(($l7 + 112) & 0xFFFFFFFF, $l1, $l10);
$l11 = (namespace\__loadI64($l7 + 128));
namespace\__storeI64($l7 + 248, $l11);
namespace\__storeI64($l7 + 240, (namespace\__loadI64($l7 + 120)));
namespace\__storeI64($l7 + 232, (namespace\__loadI64($l7 + 112)));
F1741::run(($l7 + 88) & 0xFFFFFFFF, ($l7 + 232) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l7 + 104));
$l12 = (namespace\__loadI64($l7 + 96));
$l9 = (namespace\__loadI32($l7 + 88));
if ((($l11 < 1))) { goto B197; }
namespace\f64(($l7 + 232) & 0xFFFFFFFF);
B197:
namespace\__storeI32($l7 + 340, 0);
namespace\__storeI32($l7 + 336, $l9);
namespace\__storeI64($l7 + 344, $l12);
namespace\__storeI64($l7 + 352, $l14);
F2053::run(($l7 + 64) & 0xFFFFFFFF, $l1, $l10);
$l11 = (namespace\__loadI64($l7 + 80));
namespace\__storeI64($l7 + 328, $l11);
namespace\__storeI64($l7 + 320, (namespace\__loadI64($l7 + 72)));
namespace\__storeI64($l7 + 312, (namespace\__loadI64($l7 + 64)));
$l15 = (int)(($l14 < -6917529027641081856));
if ((((($l15) ? (((($l14 >> 56) & 255)) & 31) : $l12) !== 5))) { goto B218; }
$l9 = ($l15) ? (($l7 + 336) & 0xFFFFFFFF) : $l9;
if ((((namespace\f21($l9, 1058666, 5)) === 0))) { goto B217; }
if ((((namespace\f21($l9, 1053613, 5)) === 0))) { goto B216; }
B218:
$t75 = namespace\__loadF64($l1 + 264);
F2469::run($l0, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, $l8, $t75);
if ((((namespace\__loadI64($l7 + 328)) < 1))) { goto B232; }
namespace\f64(($l7 + 312) & 0xFFFFFFFF);
B232:
if ((($l14 >= 1))) { goto B215; }
goto B214;
B217:
if ((($l11 < 1))) { goto B242; }
namespace\f64(($l7 + 312) & 0xFFFFFFFF);
B242:
if ((($l14 >= 1))) { goto B215; }
goto B214;
B216:
if ((($l11 < 1))) { goto B251; }
namespace\f64(($l7 + 312) & 0xFFFFFFFF);
B251:
if ((($l14 < 1))) { goto B214; }
B215:
namespace\f64(($l7 + 336) & 0xFFFFFFFF);
B214:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
B159:
F1897::run(($l7 + 256) & 0xFFFFFFFF, $l1, $l2, 1248296);
if ((((namespace\__loadI328U($l7 + 256)) === 0))) { goto B267; }
namespace\__storeI64($l7 + 304, (namespace\__loadI64($l7 + 280)));
namespace\__storeI64($l7 + 296, (namespace\__loadI64($l7 + 272)));
namespace\__storeI64($l7 + 288, (namespace\__loadI64($l7 + 264)));
F1898::run(($l7 + 136) & 0xFFFFFFFF, ($l7 + 288) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 304)) < 1))) { goto B278; }
namespace\f64(($l7 + 288) & 0xFFFFFFFF);
B278:
$l18 = (namespace\__loadI64($l7 + 152));
$l11 = (namespace\__loadI64($l7 + 144));
$l10 = $l11;
$l2 = (namespace\__loadI32($l7 + 136));
$l9 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 !== 0))) { goto B294; }
$l10 = $l11;
$l9 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B305; }
$l15 = ($l9 + 24) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64((($l9 + 16) & 0xFFFFFFFF)));
$t96 = namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF));
$l5 = (int)(($l14 < -6917529027641081856));
$l14 = namespace\__add64((($l5) ? (((($l14 >> 56) & 255)) & 31) : $t96), -5);
if ((((4 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B302; }
$t98 = ($l14 & 0xFFFFFFFF);
if ($t98 === 0) { goto B303; } elseif ($t98 === 1) { goto B302; } elseif ($t98 === 2) { goto B302; } elseif ($t98 === 3) { goto B302; } elseif ($t98 === 4) { goto B304; } else { goto B303; }
B305:
F304::run($l2, $l11, $l18);
goto B267;
B304:
$t99 = namespace\__loadI32($l9);
if (((namespace\f21(($l5) ? $l9 : $t99, 1057364, 9)))) { goto B302; }
if (((namespace\__loadI328U($l0 + 478)) & 1)) { goto B302; }
namespace\f65(($l7 + 40) & 0xFFFFFFFF, $l15);
$l16 = (namespace\__loadI64($l7 + 56));
namespace\__storeI64($l7 + 224, $l16);
namespace\__storeI64($l7 + 216, (namespace\__loadI64($l7 + 48)));
namespace\__storeI64($l7 + 208, (namespace\__loadI64($l7 + 40)));
F1741::run(($l7 + 16) & 0xFFFFFFFF, ($l7 + 208) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l7 + 32));
$l12 = (namespace\__loadI64($l7 + 24));
$l5 = (namespace\__loadI32($l7 + 16));
if ((($l16 < 1))) { goto B344; }
namespace\f64(($l7 + 208) & 0xFFFFFFFF);
B344:
namespace\__storeI64($l7 + 192, $l12);
namespace\__storeI32($l7 + 188, 0);
namespace\__storeI32($l7 + 184, $l5);
namespace\__storeI64($l7 + 200, $l14);
$l5 = (namespace\f365(1241208, ($l7 + 184) & 0xFFFFFFFF));
if ((($l14 < 1))) { goto B355; }
namespace\f64(($l7 + 184) & 0xFFFFFFFF);
B355:
if (((($l5 & 1) === 0))) { goto B360; }
namespace\__storeF64($l0 + 440, $l17);
goto B301;
B360:
$t114 = namespace\__loadF64($l1 + 264);
F1989::run($l7, $l15, $l17, $l17, $t114);
if ((((namespace\__loadI64($l7)) !== 1))) { goto B301; }
$l14 = (namespace\__loadI64($l7 + 8));
if (((((int)(((\unpack('e', \pack('q', $l14))[1]) > (0.0)))) === 0))) { goto B301; }
namespace\__storeI64($l0 + 440, $l14);
goto B301;
B303:
$t119 = namespace\__loadI32($l9);
if ((((namespace\f21(($l5) ? $l9 : $t119, 1053613, 5)) === 0))) { goto B301; }
B302:
$t122 = namespace\__loadF64($l1 + 264);
F2469::run($l0, $l9, $l15, $l8, $t122);
B301:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l9 = ($l9 + 48) & 0xFFFFFFFF;
continue 1;
}
B294:
$l14 = (namespace\__loadI64((($l9 + 16) & 0xFFFFFFFF)));
$t124 = namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l14 < -6917529027641081856));
if ((((($l15) ? (((($l14 >> 56) & 255)) & 31) : $t124) !== 5))) { goto B391; }
$t126 = namespace\__loadI32($l9);
if (((namespace\f21(($l15) ? $l9 : $t126, 1053613, 5)))) { goto B391; }
$t129 = namespace\__loadF64($l1 + 264);
F2469::run($l0, $l9, ($l9 + 24) & 0xFFFFFFFF, $l8, $t129);
B391:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l9 = ($l9 + 48) & 0xFFFFFFFF;
continue 1;
}
B267:
$t130 = namespace\__loadF64($l1 + 264);
F2470::run($l0, $l3, $l4, $t130);
goto B17;
B18:
$t131 = namespace\__loadF64($l1 + 264);
F2470::run($l0, $l3, $l4, $t131);
$t132 = namespace\__loadI64($l5 + 736);
$l9 = (namespace\__loadI32((((namespace\__loadI32($l5 + 2424)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t132 ^ \PHP_INT_MIN)))) { goto B16; }
$l1 = ((namespace\__loadI32($l5 + 728)) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = 255;
if ((((namespace\__loadI328U($l0 + 478)) !== 1))) { goto B426; }
$l9 = (namespace\__loadI328U($l1 + 3124));
if (((($l9 & 1) === 0))) { goto B425; }
B426:
namespace\__storeF64($l0 + 440, namespace\__fdiv((namespace\__loadF64($l1 + 2808)), (0.75)));
B425:
if (((($l9 & 2) === 0))) { goto B438; }
namespace\__storeF64($l0 + 448, namespace\__fdiv((namespace\__loadF64($l1 + 2824)), (0.75)));
B438:
if (((($l9 & 4) === 0))) { goto B444; }
namespace\__storeF64($l0 + 456, namespace\__fdiv((namespace\__loadF64($l1 + 2832)), (0.75)));
B444:
if (((($l9 & 8) === 0))) { goto B450; }
namespace\__storeI64($l7 + 176, (namespace\__loadI64($l1 + 1968)));
namespace\__storeI64($l7 + 168, (namespace\__loadI64($l1 + 1960)));
namespace\__storeI64($l7 + 160, (namespace\__loadI64($l1 + 1952)));
F997::run(($l7 + 160) & 0xFFFFFFFF);
$t150 = namespace\__loadI32($l0 + 136);
$t151 = namespace\__loadI64($l0 + 144);
$t152 = namespace\__loadI64($l0 + 152);
namespace\f325($t150, $t151, $t152);
namespace\__storeI64($l0 + 152, (namespace\__loadI64($l7 + 176)));
namespace\__storeI64($l0 + 144, (namespace\__loadI64($l7 + 168)));
namespace\__storeI64($l0 + 136, (namespace\__loadI64($l7 + 160)));
B450:
if (((($l9 & 16) === 0))) { goto B471; }
namespace\__storeI3216($l0 + 472, (namespace\__loadI3216U($l1 + 3012)));
B471:
if (((($l9 & 32) === 0))) { goto B477; }
namespace\__storeI328($l0 + 482, (namespace\__loadI328U($l1 + 3049)));
B477:
if (((($l9 & 64) === 0))) { goto B483; }
namespace\__storeI328($l0 + 483, (namespace\__loadI328U($l1 + 3102)));
B483:
if (((namespace\__s32((namespace\__s8_32($l9 & 255))) > namespace\__s32(4294967295)))) { goto B17; }
namespace\__storeI328($l0 + 484, (namespace\__loadI328U($l1 + 3103)));
B17:
$__bloodpdfEngineG0 = ($l7 + 448) & 0xFFFFFFFF;
return;
B16:
namespace\f48(514569316, 103);
namespace\__trap();
}
}
