<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1799 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l10 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l4 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B23; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $l12 + $t4;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l15 = 0.0;
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $l6 - ((($l16 + $t7) + $l17) + $t9);
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B41; }
$l15 = $l18;
if ((($l18 != (0.0)))) { goto B41; }
$l15 = 0.0;
B41:
$l13 = $l13 + $l14;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l18 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F536::run(($l10 + 72) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $l3);
if (($addr = $l10 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l19 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l10 + 568, $l19);
if (($addr = $l10 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l20 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l10 + 560, $l20);
if (($addr = $l10 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI32($l10 + 556, $l21);
if (($addr = $l10 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l22 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI32($l10 + 552, $l22);
if (($addr = $l11 + 3053) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\ord($__bloodpdfEngineM[$addr]));
if (($l23)) { goto B81; }
$l23 = 1;
if (((((F1620::run(($l10 + 552) & 0xFFFFFFFF)) & 1) === 0))) { goto B21; }
goto B20;
B81:
F1264::run(($l10 + 48) & 0xFFFFFFFF, ($l10 + 552) & 0xFFFFFFFF, $l23, ($l11 + 2312) & 0xFFFFFFFF);
$l23 = (int)(($l19 > 0));
$l19 = (namespace\__loadI64($l10 + 64));
$l20 = (namespace\__loadI64($l10 + 56));
$l21 = (namespace\__loadI32($l10 + 52));
$l22 = (namespace\__loadI32($l10 + 48));
if (($l23)) { goto B22; }
goto B21;
B23:
namespace\f48(1401749451, 1);
namespace\__trap();
B22:
namespace\f64(($l10 + 552) & 0xFFFFFFFF);
B21:
namespace\__storeI64($l10 + 536, $l20);
namespace\__storeI32($l10 + 532, $l21);
namespace\__storeI32($l10 + 528, $l22);
namespace\__storeI64($l10 + 544, $l19);
$t26 = namespace\__loadI328U($l11 + 3055);
$t27 = namespace\__loadF64($l11 + 2848);
F1351::run(($l10 + 24) & 0xFFFFFFFF, ($l10 + 528) & 0xFFFFFFFF, $t26, $t27);
$l24 = (namespace\__loadI64($l10 + 40));
namespace\__storeI64($l10 + 416, $l24);
namespace\__storeI64($l10 + 408, (namespace\__loadI64($l10 + 32)));
namespace\__storeI64($l10 + 400, (namespace\__loadI64($l10 + 24)));
if ((($l19 < 1))) { goto B126; }
namespace\f64(($l10 + 528) & 0xFFFFFFFF);
B126:
namespace\f65($l10, ($l10 + 400) & 0xFFFFFFFF);
$l23 = 0;
$l19 = (namespace\__loadI64($l10 + 16));
$l20 = (namespace\__loadI64($l10 + 8));
$l21 = (namespace\__loadI32($l10 + 4));
$l22 = (namespace\__loadI32($l10));
if ((($l24 < 1))) { goto B20; }
namespace\f64(($l10 + 400) & 0xFFFFFFFF);
B20:
$l25 = ($l0 + 8) & 0xFFFFFFFF;
$l13 = $l13 + $l18;
namespace\__storeI32($l10 + 508, $l21);
namespace\__storeI32($l10 + 504, $l22);
namespace\__storeI64($l10 + 520, $l19);
namespace\__storeI64($l10 + 512, $l20);
if (((((($l19 < -6917529027641081856)) ? (((($l19 >> 56) & 255)) & 31) : $l20) !== 0))) { goto B152; }
if ((($l19 < 1))) { goto B155; }
namespace\f64(($l10 + 504) & 0xFFFFFFFF);
B155:
if ((($l9 !== 4294967295))) { goto B160; }
namespace\__zero24($l10 + 312);
namespace\__storeI64($l10 + 304, 0);
namespace\__storeI64($l10 + 336, (namespace\__loadI64($l7)));
namespace\__storeI64($l10 + 344, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l10 + 352, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l10 + 360, (namespace\__loadI64($l7 + 24)));
namespace\__storeI64($l10 + 368, (namespace\__loadI64($l8)));
namespace\__storeI64($l10 + 376, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l10 + 384, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l10 + 392, (namespace\__loadI64($l8 + 24)));
$l9 = (F1188::run($l1, ($l10 + 304) & 0xFFFFFFFF));
B160:
namespace\__storeF64($l10 + 296, $l13);
namespace\__storeF64($l10 + 288, $l6);
namespace\__storeI64($l10 + 280, 0);
namespace\__storeF64($l10 + 272, $l5);
namespace\__storeI64($l10 + 120, 0);
namespace\__storeI64($l10 + 128, 0);
namespace\__storeI64($l10 + 136, 0);
F146::run($l25, 11, ($l10 + 272) & 0xFFFFFFFF, $l4, $l9, 0, 0, ($l10 + 120) & 0xFFFFFFFF);
$l1 = 1;
goto B151;
B152:
F1807::run(($l10 + 480) & 0xFFFFFFFF, $l1, $l2, $l4);
if (($addr = $l10 + 496) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l10 + 500) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
if (($l23 & $t50)) { goto B201; }
if (((F1371::run($l2, $l21, ($l10 + 504) & 0xFFFFFFFF)) & 1)) { goto B201; }
$l1 = 0;
if ((($l19 < 1))) { goto B151; }
namespace\f64(($l10 + 504) & 0xFFFFFFFF);
goto B151;
B201:
if (($addr = $l1 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l10 + 472, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 1880) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l10 + 464, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 1856) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l10 + 456, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 1832) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l10 + 448, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l10 + 440, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l10 + 432, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l10 + 424, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$l23 = ($l1 + 1752) & 0xFFFFFFFF;
if (($addr = $l11 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t62 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $l16 + ($l5 + $l17);
if (($addr = $l10 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t63 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t65 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l11 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t66 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l11 + 3054) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t67 = \ord($__bloodpdfEngineM[$addr]);
$l22 = (F127::run($l2, $l23, $l21, ($l10 + 504) & 0xFFFFFFFF, $t62, ($l11 + 3028) & 0xFFFFFFFF, $l18, ($l12 + $l14) + $t63, $t64, 0.0, 1, $t65, $t66, $t67));
if ((($l19 < 1))) { goto B252; }
namespace\f64(($l10 + 504) & 0xFFFFFFFF);
B252:
if (($addr = $l11 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t70 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l26 = (F1265::run($l2, $l21, $t70));
if (($addr = $l11 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t72 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l11 + 2952) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t73 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = (F1347::run($l2, $l21, $t72, $t73));
if (($l26 & 1)) { goto B268; }
if ((($l14 == (0.0)))) { goto B267; }
B268:
F129::run($l23, $l22, $l26, $l14);
B267:
$l19 = $l22;
$l14 = (F132::run($l23, $l19));
if (((((int)(($l14 > ($l15 + (0.01))))) === 0))) { goto B276; }
if ((((namespace\__loadI328U($l11 + 3055)) === 1))) { goto B276; }
F522::run($l23, ($l10 + 424) & 0xFFFFFFFF);
$l1 = 0;
goto B151;
B276:
$l11 = (F1808::run($l11));
if (((($l11 & 255) === 0))) { goto B289; }
$l15 = (F1288::run($l18, $l15, $l14, $l11));
if ((($l15 == $l18))) { goto B289; }
F686::run($l23, $l19, $l15 - $l18, 0.0);
B289:
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l3 ^ \PHP_INT_MIN) < ($t85 ^ \PHP_INT_MIN)))) { goto B300; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t88 = namespace\__loadI32((((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F106::run($l23, $l22, $t88);
if ((($l9 !== 4294967295))) { goto B309; }
namespace\__zero24($l10 + 184);
namespace\__storeI64($l10 + 176, 0);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l10 + 208, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l10 + 216, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l10 + 224, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l10 + 232, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l10 + 240, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l10 + 248, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l10 + 256, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l10 + 264, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$l9 = (F1188::run($l1, ($l10 + 176) & 0xFFFFFFFF));
B309:
namespace\__storeF64($l10 + 160, $l6);
namespace\__storeI64($l10 + 152, 0);
namespace\__storeF64($l10 + 144, $l5);
namespace\__storeI64($l10 + 96, 0);
namespace\__storeI64($l10 + 104, 0);
namespace\__storeI64($l10 + 112, 0);
if (($addr = $l10 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t99 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
namespace\__storeF64($l10 + 168, $l13 + $t99);
$l1 = 1;
F146::run($l25, 11, ($l10 + 144) & 0xFFFFFFFF, $l4, $l9, $l22, 1, ($l10 + 96) & 0xFFFFFFFF);
goto B151;
B300:
namespace\f48(1401749451, 261);
namespace\__trap();
B151:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l10 + 576) & 0xFFFFFFFF;
}
}
