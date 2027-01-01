<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2037 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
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
$l22 = 0;
$l5 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__zero24($l5 + 88);
namespace\f75($l5, 0, 0, 0, 8, 3987313295);
$l6 = (namespace\__loadI64($l5 + 8));
$l7 = (namespace\__loadI32($l5));
namespace\__storeI328($l7 + 4, 0);
namespace\__storeI32($l7, 0);
namespace\__storeI32($l5 + 68, 0);
namespace\__storeI64($l5 + 80, $l6);
namespace\__storeI32($l5 + 64, $l7);
$l6 = (namespace\__loadI64($l4 + 16));
$t3 = namespace\__loadI64($l4 + 8);
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t3;
$l9 = ($l8 & 0xFFFFFFFF);
$t4 = namespace\__loadI32($l4);
$l10 = ($l7) ? $l4 : $t4;
$l6 = 1;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B50; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
namespace\__storeI64($l5 + 72, $l6);
$l11 = (namespace\__loadI32($l5 + 64));
$l4 = ($l11 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l4 + 4)) !== 1))) { goto B55; }
$l7 = ($l7 - ((int)(($l7 !== 0)))) & 0xFFFFFFFF;
$t9 = namespace\__loadI32($l5 + 88);
$l6 = (namespace\__loadI64($l5 + 96));
$l4 = ((($t9 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l6 === 0))) === 0))) { goto B69; }
$l6 = 0;
goto B48;
B69:
if ((((namespace\__loadI32($l4)) <= $l7))) { goto B48; }
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
continue 1;
}
B55:
$l12 = (namespace\__loadI64($l1 + 152));
$l13 = (namespace\__loadI32($l4));
$l6 = $l13;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B47; }
$l14 = (namespace\__loadI32($l1 + 144));
$l15 = ($l14 + ((($l13 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l15 + 26) & 0xFFFFFFFF))) !== 1))) { goto B93; }
$l4 = 0;
$t20 = namespace\__loadI64($l2 + 2432);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN)))) { goto B101; }
$l4 = (namespace\__loadI32((((namespace\__loadI32($l2 + 2424)) + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B101:
$t24 = namespace\__loadI64($l2 + 736);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t24 ^ \PHP_INT_MIN)))) { goto B92; }
$l16 = ((namespace\__loadI32($l2 + 728)) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l16 + 3035)) === 20))) { goto B47; }
$l17 = (namespace\__loadI64($l16 + 2392));
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l17))) { goto B120; }
$l4 = ($l18 & 0xFFFFFFFF);
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
$l19 = ((namespace\__loadI32($l16 + 2384)) + (($l4 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l19 + 16));
$t33 = namespace\__loadI64($l19 + 8);
$l4 = (int)(($l6 < -6917529027641081856));
if ((((($l4) ? (((($l6 >> 56) & 255)) & 31) : $t33) !== $l8))) { continue 1; }
if ((($l8 === 0))) { goto B135; }
$t36 = namespace\__loadI32($l19);
if (((namespace\f21(($l4) ? $l19 : $t36, $l10, $l9)))) { continue 1; }
B135:
$l20 = (namespace\__loadI64($l5 + 96));
$l6 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l4 = ((namespace\__loadI32($l5 + 88)) + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32((($l19 + 24) & 0xFFFFFFFF)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if ((($l6 === 0))) { goto B151; }
$l19 = (namespace\__loadI32((($l4 + 4294967288) & 0xFFFFFFFF)));
if ((($l19 < $l7))) { goto B151; }
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
if ((($l19 !== $l7))) { continue 1; }
goto B150;
}
B151:
$l4 = (namespace\f74(($l5 + 88) & 0xFFFFFFFF, 8, 3987313295));
namespace\__storeI32($l4, $l7);
B150:
namespace\__storeI32($l4 + 4, $l21);
continue 1;
}
B120:
$l6 = (namespace\__loadI64($l16 + 2440));
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B178; }
$l19 = ((namespace\__loadI32($l16 + 2432)) + $l4) & 0xFFFFFFFF;
$l18 = (namespace\__loadI64((($l19 + 16) & 0xFFFFFFFF)));
$t51 = namespace\__loadI64((($l19 + 8) & 0xFFFFFFFF));
$l21 = (int)(($l18 < -6917529027641081856));
if ((((($l21) ? (((($l18 >> 56) & 255)) & 31) : $t51) !== $l8))) { goto B183; }
if ((($l8 === 0))) { goto B192; }
$t54 = namespace\__loadI32($l19);
if (((namespace\f21(($l21) ? $l19 : $t54, $l10, $l9)))) { goto B183; }
B192:
$l19 = (namespace\__loadI32((($l19 + 24) & 0xFFFFFFFF)));
$l18 = (namespace\__loadI64($l5 + 96));
if ((($l18 === 0))) { goto B202; }
$l22 = ((((namespace\__loadI32($l5 + 88)) + (((($l18 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32($l22));
$t62 = (int)((($l19 >= 0x80000000 ? $l19 - 0x100000000 : $l19) < namespace\__s32(0)));
$l19 = ($l21 + $l19) & 0xFFFFFFFF;
if ((($t62 !== ((int)((($l19 >= 0x80000000 ? $l19 - 0x100000000 : $l19) < ($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21))))))) { goto B91; }
namespace\__storeI32($l22, $l19);
goto B183;
B202:
$l21 = (namespace\f74(($l5 + 88) & 0xFFFFFFFF, 8, 3987313295));
namespace\__storeI32($l21 + 4, $l19);
namespace\__storeI32($l21, $l7);
B183:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
B178:
$l6 = (namespace\__loadI64($l16 + 2416));
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B231; }
$l19 = ((namespace\__loadI32($l16 + 2408)) + $l4) & 0xFFFFFFFF;
$l18 = (namespace\__loadI64((($l19 + 16) & 0xFFFFFFFF)));
$t69 = namespace\__loadI64((($l19 + 8) & 0xFFFFFFFF));
$l21 = (int)(($l18 < -6917529027641081856));
if ((((($l21) ? (((($l18 >> 56) & 255)) & 31) : $t69) !== $l8))) { goto B236; }
if ((($l8 === 0))) { goto B245; }
$t72 = namespace\__loadI32($l19);
if (((namespace\f21(($l21) ? $l19 : $t72, $l10, $l9)))) { goto B236; }
B245:
$l19 = (namespace\__loadI32((($l19 + 24) & 0xFFFFFFFF)));
$l18 = (namespace\__loadI64($l5 + 96));
if ((($l18 === 0))) { goto B255; }
namespace\__storeI32((((((namespace\__loadI32($l5 + 88)) + (((($l18 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF), $l19);
goto B236;
B255:
$l21 = (namespace\f74(($l5 + 88) & 0xFFFFFFFF, 8, 3987313295));
namespace\__storeI32($l21 + 4, $l19);
namespace\__storeI32($l21, $l7);
B236:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
B231:
if ((($l13 !== $l3))) { goto B93; }
if ((((namespace\__loadI64($l5 + 80)) === 0))) { goto B276; }
namespace\f85($l11);
B276:
namespace\__zero24($l5 + 40);
$l19 = (namespace\__loadI32($l5 + 88));
$l4 = ($l19 + 4) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l5 + 96));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B290; }
$l7 = (namespace\__loadI32($l4));
namespace\__storeI32((namespace\f74(($l5 + 40) & 0xFFFFFFFF, 4, 3987313295)), $l7);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
B290:
if ((((namespace\__loadI64($l5 + 104)) === 0))) { goto B304; }
namespace\f85($l19);
B304:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l5 + 56)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l5 + 48)));
namespace\__storeI64($l0, (namespace\__loadI64($l5 + 40)));
goto B49;
B93:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B90; }
$l4 = (namespace\f74(($l5 + 64) & 0xFFFFFFFF, 8, 3987313295));
namespace\__storeI328($l4 + 4, 1);
namespace\__storeI32($l4, $l13);
namespace\__storeI64($l5 + 16, 0);
namespace\__storeI64($l5 + 24, 0);
namespace\__storeI64($l5 + 32, 0);
$l19 = (namespace\__loadI32((($l15 + 4) & 0xFFFFFFFF)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = $l19;
if ((($l4 === 4294967295))) { goto B330; }
namespace\f134(($l5 + 16) & 0xFFFFFFFF, $l4);
$l19 = 4294967295;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { continue 1; }
$l19 = (namespace\__loadI32((((($l14 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
}
B330:
$l21 = (namespace\__loadI32($l5 + 16));
$l6 = (namespace\__loadI64($l5 + 24));
$l4 = ((($l21 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B350; }
$l19 = (namespace\__loadI32($l4));
$l16 = (namespace\f74(($l5 + 64) & 0xFFFFFFFF, 8, 3987313295));
namespace\__storeI328($l16 + 4, 0);
namespace\__storeI32($l16, $l19);
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
continue 1;
}
B350:
if ((((namespace\__loadI64($l5 + 32)) === 0))) { goto B47; }
namespace\f85($l21);
goto B47;
B92:
namespace\f48(1993656647, 98);
namespace\__trap();
B91:
namespace\f45(1993656647, 220);
namespace\__trap();
B90:
namespace\f45(1993656647, 299);
namespace\__trap();
B50:
if ((((namespace\__loadI64($l5 + 80)) === 0))) { goto B381; }
namespace\f85((namespace\__loadI6432U($l5 + 64)));
B381:
if ((((namespace\__loadI64($l5 + 104)) === 0))) { goto B388; }
namespace\f85((namespace\__loadI6432U($l5 + 88)));
B388:
namespace\__zero24($l0);
B49:
$__bloodpdfEngineG0 = ($l5 + 112) & 0xFFFFFFFF;
return;
B48:
namespace\__storeI64($l5 + 96, $l6);
B47:
$l6 = (namespace\__loadI64($l5 + 72));
continue 1;
}
}
}
