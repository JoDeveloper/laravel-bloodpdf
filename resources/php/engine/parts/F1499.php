<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1499 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineTicks;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
if ((($l12 <= (0.001)))) { goto B24; }
if ((($l3 === 0))) { goto B24; }
$l15 = (namespace\f268($l3, 1, 2621328133));
if (((($l13 & 1) === 0))) { goto B31; }
$l16 = ($l15 & 0xFFFFFFFF);
$l17 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l17))) { goto B31; }
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
$l19 = 0.0;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = ($l20 & 0xFFFFFFFF);
$l13 = ($l16 + $l21) & 0xFFFFFFFF;
$l21 = ($l2 + (($l21 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l20))) { goto B60; }
if (((namespace\__loadI328U($l13)))) { goto B66; }
$l22 = (namespace\__loadI64($l21));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B54; }
$l23 = ($l22 & 0xFFFFFFFF);
if (((namespace\__loadI328U((($l6 + $l23) & 0xFFFFFFFF))))) { goto B65; }
if ((!(($l22 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B53; }
if ((!(($l22 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B52; }
$l24 = ($l23 << (3 & 31)) & 0xFFFFFFFF;
$t14 = namespace\__loadF64((($l0 + $l24) & 0xFFFFFFFF));
$t15 = namespace\__loadF64((($l4 + $l24) & 0xFFFFFFFF));
if (((((int)(($t14 >= ($t15 + (-0.0001))))) === 0))) { goto B65; }
namespace\__storeI328($l13, 1);
B66:
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l21 = ($l21 + 8) & 0xFFFFFFFF;
continue 1;
B65:
break;
}
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l25 = 1.0;
if (((($l14 & 1) === 0))) { goto B98; }
if ((!(($l22 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B51; }
$l25 = (namespace\__loadF64((($l10 + (($l23 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l25 < (0.0001)))) { goto B103; }
if ((($l25 != $l25))) { goto B103; }
if ((($l25 != (0.0001)))) { goto B98; }
B103:
$l25 = 0.0001;
B98:
$l19 = $l19 + $l25;
continue 1;
B60:
break;
}
if ((($l19 <= (0.0)))) { goto B31; }
if ((($l12 <= (0.001)))) { goto B31; }
$l26 = 0;
$l27 = 0.0;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = ($l20 & 0xFFFFFFFF);
$l13 = ($l16 + $l21) & 0xFFFFFFFF;
$l21 = ($l2 + (($l21 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l20))) { goto B132; }
if (((namespace\__loadI328U($l13)))) { goto B138; }
$l22 = (namespace\__loadI64($l21));
$l25 = 1.0;
if (((($l14 & 1) === 0))) { goto B145; }
if ((!(($l22 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B50; }
$l25 = (namespace\__loadF64((($l10 + (((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l25 < (0.0001)))) { goto B150; }
if ((($l25 != $l25))) { goto B150; }
if ((($l25 != (0.0001)))) { goto B145; }
B150:
$l25 = 0.0001;
B145:
if ((!(($l22 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B49; }
$l23 = ($l22 & 0xFFFFFFFF);
if (((namespace\__loadI328U((($l6 + $l23) & 0xFFFFFFFF))))) { goto B138; }
if ((!(($l22 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B48; }
if ((!(($l22 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B47; }
$l23 = ($l23 << (3 & 31)) & 0xFFFFFFFF;
$l24 = ($l0 + $l23) & 0xFFFFFFFF;
$l28 = (namespace\__loadF64($l24));
$t41 = namespace\__loadF64((($l4 + $l23) & 0xFFFFFFFF));
$t42 = ($l12 * (namespace\__fdiv($l25, $l19))) + $l28;
$l25 = $t41;
if ((($t42 >= ($l25 + (-0.0001))))) { goto B137; }
B138:
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l21 = ($l21 + 8) & 0xFFFFFFFF;
continue 1;
B137:
break;
}
$l28 = $l25 - $l28;
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B190; }
if ((($l28 != (0.0)))) { goto B189; }
B190:
$l28 = 0.0;
B189:
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
namespace\__storeF64($l24, $l25);
$l26 = 1;
namespace\__storeI328($l13, 1);
$l27 = $l27 + $l28;
continue 1;
B132:
break;
}
if (($l26 & 1)) { goto B46; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B210; }
if (((namespace\__loadI328U($l16)))) { goto B215; }
$l20 = (namespace\__loadI64($l2));
$l25 = 1.0;
if (((($l14 & 1) === 0))) { goto B222; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B45; }
$l25 = (namespace\__loadF64((($l10 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l25 < (0.0001)))) { goto B227; }
if ((($l25 != $l25))) { goto B227; }
if ((($l25 != (0.0001)))) { goto B222; }
B227:
$l25 = 0.0001;
B222:
if ((!(($l20 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B37; }
$l13 = ($l0 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t58 = namespace\__loadF64($l13);
namespace\__storeF64($l13, ($l12 * (namespace\__fdiv($l25, $l19))) + $t58);
B215:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B210:
namespace\f85($l15 & 4294967295);
goto B24;
B54:
namespace\f48(1310664066, 49);
namespace\__trap();
B53:
namespace\f48(1310664066, 57);
namespace\__trap();
B52:
namespace\f48(1310664066, 53);
namespace\__trap();
B51:
namespace\f48(1310664066, 77);
namespace\__trap();
B50:
namespace\f48(1310664066, 116);
namespace\__trap();
B49:
namespace\f48(1310664066, 129);
namespace\__trap();
B48:
namespace\f48(1310664066, 134);
namespace\__trap();
B47:
namespace\f48(1310664066, 139);
namespace\__trap();
B46:
$l12 = $l12 - $l27;
continue 1;
B45:
break;
}
namespace\f48(1310664066, 200);
namespace\__trap();
B37:
namespace\f48(1310664066, 209);
namespace\__trap();
B31:
namespace\f85($l15 & 4294967295);
if (((((int)(($l12 > (0.001)))) === 0))) { goto B24; }
$l28 = 0.0;
$l20 = 0;
$l23 = $l14 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = ($l2 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l20))) { goto B298; }
$l22 = (namespace\__loadI64($l13));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B23; }
$l13 = ($l13 + 8) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l21 = ($l22 & 0xFFFFFFFF);
if (((namespace\__loadI328U((($l8 + $l21) & 0xFFFFFFFF))))) { continue 1; }
break;
}
$l25 = 1.0;
if ((($l23 === 0))) { goto B316; }
if ((!(($l22 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B22; }
$l25 = (namespace\__loadF64((($l10 + (($l21 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l25 < (0.0001)))) { goto B321; }
if ((($l25 != $l25))) { goto B321; }
if ((($l25 != (0.0001)))) { goto B316; }
B321:
$l25 = 0.0001;
B316:
$l28 = $l28 + $l25;
continue 1;
B298:
break;
}
$l19 = 0.0;
if ((($l28 > (0.0)))) { goto B340; }
$l21 = $l14 & 1;
$l20 = $l3;
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 0))) { goto B339; }
$l25 = 1.0;
if ((($l21 === 0))) { goto B351; }
$l22 = (namespace\__loadI64($l13));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B18; }
$l25 = (namespace\__loadF64((($l10 + (((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l25 < (0.0001)))) { goto B358; }
if ((($l25 != $l25))) { goto B358; }
if ((($l25 != (0.0001)))) { goto B351; }
B358:
$l25 = 0.0001;
B351:
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l13 = ($l13 + 8) & 0xFFFFFFFF;
$l19 = $l19 + $l25;
continue 1;
}
B340:
$l21 = $l14 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B24; }
$l20 = (namespace\__loadI64($l2));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B21; }
$l13 = ($l20 & 0xFFFFFFFF);
if (((namespace\__loadI328U((($l8 + $l13) & 0xFFFFFFFF))))) { goto B385; }
$l25 = 1.0;
if ((($l21 === 0))) { goto B391; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B20; }
$l25 = (namespace\__loadF64((($l10 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l25 < (0.0001)))) { goto B396; }
if ((($l25 != $l25))) { goto B396; }
if ((($l25 != (0.0001)))) { goto B391; }
B396:
$l25 = 0.0001;
B391:
if ((!(($l20 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B19; }
$l13 = ($l0 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t92 = namespace\__loadF64($l13);
namespace\__storeF64($l13, ($l12 * (namespace\__fdiv($l25, $l28))) + $t92);
B385:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B339:
if (((((int)(($l19 > (0.0)))) === 0))) { goto B24; }
$l21 = $l14 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B24; }
$l20 = (namespace\__loadI64($l2));
$l25 = 1.0;
if ((($l21 === 0))) { goto B429; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B17; }
$l25 = (namespace\__loadF64((($l10 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l25 < (0.0001)))) { goto B434; }
if ((($l25 != $l25))) { goto B434; }
if ((($l25 != (0.0001)))) { goto B429; }
B434:
$l25 = 0.0001;
B429:
if ((!(($l20 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B16; }
$l13 = ($l0 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t103 = namespace\__loadF64($l13);
namespace\__storeF64($l13, ($l12 * (namespace\__fdiv($l25, $l19))) + $t103);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B24:
return;
B23:
namespace\f48(1310664066, 240);
namespace\__trap();
B22:
namespace\f48(1310664066, 251);
namespace\__trap();
B21:
namespace\f48(1310664066, 269);
namespace\__trap();
B20:
namespace\f48(1310664066, 277);
namespace\__trap();
B19:
namespace\f48(1310664066, 286);
namespace\__trap();
B18:
namespace\f48(1310664066, 313);
namespace\__trap();
B17:
namespace\f48(1310664066, 333);
namespace\__trap();
B16:
namespace\f48(1310664066, 342);
namespace\__trap();
}
}
