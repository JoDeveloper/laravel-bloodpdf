<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2047 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l3 >= 256))) { goto B20; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F787::run($l0, $l1, $l2, $l5);
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l6 === 4294967295))) { goto B27; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $l6;
if ((!(($l7 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B27; }
F788::run($l0, $l1, $l2, $l5);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $l2;
if ((!(($l8 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B48; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l7 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B47; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l9 + 536) & 0xFFFFFFFF))) === 0))) { goto B70; }
if ((((namespace\__loadI64($l0 + 3032)) === 0))) { goto B70; }
namespace\__storeI64($l4 + 200, (namespace\__loadI64((($l9 + 544) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 192, (namespace\__loadI64((($l9 + 536) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 184, (namespace\__loadI64((($l9 + 528) & 0xFFFFFFFF))));
F546::run(($l4 + 184) & 0xFFFFFFFF);
$l9 = (namespace\__loadI32($l4 + 184));
$l13 = (namespace\__loadI64($l4 + 192));
F594::run($l0, (($l13 === 0)) ? 1299392 : $l9, $l13, $l2, 0);
if ((((namespace\__loadI64($l4 + 200)) === 0))) { goto B70; }
namespace\f85($l9);
B70:
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l7 ^ \PHP_INT_MIN) < ($t26 ^ \PHP_INT_MIN)))) { goto B46; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (namespace\__loadI32((((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 684) & 0xFFFFFFFF)));
if ((($l9 === 4294967295))) { goto B101; }
$t31 = namespace\__loadI64($l0 + 3080);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t31 ^ \PHP_INT_MIN)))) { goto B101; }
$l14 = (namespace\__loadI64($l0 + 2648));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B101; }
$l15 = ((namespace\__loadI32($l0 + 3072)) + ((($l9 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l4 + 160, (namespace\__loadI64((($l15 + 104) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 168, (namespace\__loadI64((($l15 + 112) & 0xFFFFFFFF))));
$l13 = (namespace\__loadI64((($l15 + 120) & 0xFFFFFFFF)));
namespace\__storeI64($l4 + 176, $l13);
if ((($l13 > 0))) { goto B125; }
if ((($l13 !== -5764607523034234880))) { goto B124; }
B125:
namespace\f73(($l4 + 160) & 0xFFFFFFFF);
B124:
$l15 = (namespace\__loadI32($l0 + 2640));
$l16 = ($l15 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t42 = namespace\__loadI32((($l16 + 688) & 0xFFFFFFFF));
$l13 = (namespace\__loadI64((($l16 + 696) & 0xFFFFFFFF)));
if (((F789::run((($l13 === 0)) ? 1299392 : $t42, $l13, ($l4 + 160) & 0xFFFFFFFF)) & 1)) { goto B133; }
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B143; }
namespace\__store24($l4 + 64, 0, $l14, $l15);
F601::run(($l4 + 64) & 0xFFFFFFFF, $l14, $l14, 2393348797);
$l15 = (namespace\__loadI32($l4 + 64));
$l14 = (namespace\__loadI64($l4 + 72));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l4 + 80)), $l14, $l15);
B143:
F71::run(((($l15 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 688) & 0xFFFFFFFF, ($l4 + 160) & 0xFFFFFFFF, $l9);
B133:
if ((!(($l8 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B45; }
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B166; }
namespace\__store24($l4 + 64, 0, $l14, $l15);
F601::run(($l4 + 64) & 0xFFFFFFFF, $l14, $l14, 2393348797);
$l15 = (namespace\__loadI32($l4 + 64));
$l8 = (namespace\__loadI64($l4 + 72));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l4 + 80)), $l8, $l15);
B166:
F71::run(((($l15 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 712) & 0xFFFFFFFF, ($l4 + 160) & 0xFFFFFFFF, $l9);
if ((((namespace\__loadI64($l4 + 176)) < 1))) { goto B101; }
namespace\f64(($l4 + 160) & 0xFFFFFFFF);
B101:
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B44; }
$l17 = (1.0) - $l10;
$l11 = $l17 * $l11;
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64((($l9 + 304) & 0xFFFFFFFF)));
$t63 = namespace\__loadI64((($l9 + 296) & 0xFFFFFFFF));
if (((((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t63) === 0))) { goto B198; }
$l15 = ($l0 + 2488) & 0xFFFFFFFF;
if (((F790::run($l15, ($l9 + 288) & 0xFFFFFFFF)) & 1)) { goto B198; }
$l16 = (namespace\__loadI32($l0 + 2744));
$l9 = (namespace\f74(($l0 + 2736) & 0xFFFFFFFF, 16, 2393348797));
namespace\__storeI32($l9 + 8, $l2);
namespace\__storeF64($l9, ($l5 * $l10) + $l11);
$t69 = namespace\__loadI64($l0 + 2624);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t69 ^ \PHP_INT_MIN)))) { goto B43; }
$l9 = ((namespace\__loadI32($l0 + 2616)) + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l4 + 136, (namespace\__loadI64((($l9 + 288) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 144, (namespace\__loadI64((($l9 + 296) & 0xFFFFFFFF))));
$l8 = (namespace\__loadI64((($l9 + 304) & 0xFFFFFFFF)));
namespace\__storeI64($l4 + 152, $l8);
if ((($l8 > 0))) { goto B230; }
if ((($l8 !== -5764607523034234880))) { goto B229; }
B230:
namespace\f73(($l4 + 136) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l4 + 152));
B229:
$t78 = namespace\__loadI32($l4 + 136);
$t79 = namespace\__loadI32($l4 + 140);
$t80 = namespace\__loadI64($l4 + 144);
F363::run($l15, $t78, $t79, $t80, $l8, $l16);
$l8 = (namespace\__loadI64($l0 + 2624));
B198:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B42; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 690) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l15 === 0))) { goto B249; }
$l16 = ($l9 + 376) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l16));
$l18 = ($l9 + 368) & 0xFFFFFFFF;
$t87 = namespace\__loadI64($l18);
if (((((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t87) === 0))) { goto B249; }
$l8 = (namespace\__loadI64($l16));
namespace\__storeI64($l4 + 112, $l8);
namespace\__storeI64($l4 + 104, (namespace\__loadI64($l18)));
namespace\__storeI64($l4 + 96, (namespace\__loadI64((($l9 + 360) & 0xFFFFFFFF))));
$l19 = ($l5 * $l10) + $l11;
if ((($l8 > 0))) { goto B274; }
if ((($l8 !== -5764607523034234880))) { goto B273; }
B274:
namespace\f73(($l4 + 96) & 0xFFFFFFFF);
B273:
namespace\__storeI328($l4 + 133, $l15);
namespace\__storeI32($l4 + 128, $l2);
namespace\__storeF64($l4 + 120, $l19);
namespace\__storeI328($l4 + 132, (namespace\__loadI328U((($l9 + 689) & 0xFFFFFFFF))));
$t95 = namespace\f74(($l0 + 2760) & 0xFFFFFFFF, 40, 2393348797);
namespace\__copy($__bloodpdfEngineM, $t95, ($l4 + 96) & 0xFFFFFFFF, 40);
$l8 = (namespace\__loadI64($l0 + 2624));
B249:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B41; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t99 = namespace\__loadI64((($l6 + 272) & 0xFFFFFFFF));
$t100 = namespace\__loadI64((($l6 + 280) & 0xFFFFFFFF));
if (((((F321::run($l1, $t99, $t100)) & 1) === 0))) { goto B27; }
$l9 = ($l4 + 32) & 0xFFFFFFFF;
$l12 = $l12 * $l17;
if ((((namespace\__loadI3216U($l1 + 100)) === 0))) { goto B40; }
$t105 = namespace\__loadI64($l0 + 2112);
$l7 = (namespace\__loadI6432U($l1 + 96));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t105 ^ \PHP_INT_MIN)))) { goto B40; }
F1161::run(($l4 + 64) & 0xFFFFFFFF, ($l0 + 1896) & 0xFFFFFFFF, $l7);
$l15 = (namespace\__loadI32($l4 + 88));
goto B39;
B48:
namespace\f48(1196674398, 39);
namespace\__trap();
B47:
namespace\f48(1196674398, 49);
namespace\__trap();
B46:
namespace\f48(1196674398, 73);
namespace\__trap();
B45:
namespace\f48(1196674398, 132);
namespace\__trap();
B44:
namespace\f48(1196674398, 140);
namespace\__trap();
B43:
namespace\f48(1196674398, 178);
namespace\__trap();
B42:
namespace\f48(1196674398, 187);
namespace\__trap();
B41:
namespace\f48(1196674398, 233);
namespace\__trap();
B40:
$l15 = (namespace\__loadI32($l1 + 80));
B39:
namespace\__storeI64($l9 + 16, (namespace\__loadI64((($l6 + 280) & 0xFFFFFFFF))));
namespace\__storeI64($l9, (namespace\__loadI64((($l6 + 264) & 0xFFFFFFFF))));
namespace\__storeI64($l9 + 8, (namespace\__loadI64((($l6 + 272) & 0xFFFFFFFF))));
$t113 = namespace\__loadF64($l1 + 24);
namespace\__storeF64($l4 + 24, $l10 * $t113);
$t114 = namespace\__loadF64($l1 + 16);
namespace\__storeF64($l4 + 16, $l10 * $t114);
namespace\__storeF64($l4 + 8, ($l5 * $l10) + $l11);
$t115 = namespace\__loadF64($l1);
namespace\__storeF64($l4, ($l10 * $t115) + $l12);
$l7 = (namespace\__loadI64($l4 + 48));
if ((($l7 > 0))) { goto B358; }
if ((($l7 !== -5764607523034234880))) { goto B357; }
B358:
namespace\f73($l9);
B357:
namespace\__storeI32($l4 + 60, $l2);
namespace\__storeI32($l4 + 56, $l15);
$t119 = F68::run(($l0 + 2784) & 0xFFFFFFFF, 64, 2393348797);
namespace\__copy($__bloodpdfEngineM, $t119, $l4, 64);
B27:
$l6 = ($l3 + 1) & 0xFFFFFFFF;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B20; }
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t122 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2047::run($l0, ($t122 + $l3) & 0xFFFFFFFF, $l2, $l6);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
B20:
$__bloodpdfEngineG0 = ($l4 + 208) & 0xFFFFFFFF;
}
}
