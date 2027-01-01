<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2410 {
public static function run($l0, $l1, $l2, $l3) {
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
$l22 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = (namespace\f267($l2, 1, 3221789689));
namespace\f78($l4, 0, 0, 0, 4, $l2, 0, 3221789689);
namespace\__storeI64($l4 + 32, 0);
namespace\__storeI32($l4 + 28, 0);
namespace\__storeI64($l4 + 40, (namespace\__loadI64($l4 + 16)));
namespace\__storeI6432($l4 + 24, (namespace\__loadI64($l4)));
$l7 = $l2;
$l8 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B33; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B38; }
namespace\__storeI32((namespace\f74(($l4 + 24) & 0xFFFFFFFF, 4, 3221789689)), $l5);
B38:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B33:
$l9 = ($l6 & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l4 + 32));
$l10 = ($l6 & 0xFFFFFFFF);
if ((((1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B58; }
$t9 = $l10;
if ($t9 === 0) { goto B62; } elseif ($t9 === 1) { goto B61; } else { goto B62; }
B62:
if ((((namespace\__loadI64($l4 + 40)) === 0))) { goto B56; }
namespace\f85((namespace\__loadI6432U($l4 + 24)));
goto B56;
B61:
$l5 = (namespace\__loadI32($l4 + 24));
$l8 = (namespace\__loadI32($l5));
if ((((namespace\__loadI64($l4 + 40)) === 0))) { goto B77; }
namespace\f85($l5);
B77:
if ((!(($l8 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B57; }
namespace\__storeI328((($l9 + $l8) & 0xFFFFFFFF), 1);
goto B56;
B58:
$l11 = ($l2 & 0xFFFFFFFF);
$l12 = (namespace\__loadI32($l4 + 24));
$l13 = $l12;
$l7 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l6))) { goto B98; }
$l14 = (namespace\__loadI32((($l12 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l14 >= $l11))) { goto B96; }
$l15 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l16 = (namespace\__loadI32((($l1 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l8 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l7 === 0))) === 0))) { goto B111; }
$l7 = 0;
goto B95;
B111:
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l5 >= $l11))) { goto B97; }
if ((((namespace\__loadI32((($l1 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) <= $l16))) { goto B95; }
namespace\__storeI32((($l8 + 4) & 0xFFFFFFFF), $l5);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
B98:
$l17 = (namespace\f267($l6, 4, 3221789689));
$l16 = ($l17 & 0xFFFFFFFF);
$l8 = 0;
$l7 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B137; }
$l5 = (namespace\__loadI32((($l12 + $l8) & 0xFFFFFFFF)));
if ((($l5 >= $l11))) { goto B136; }
$t32 = namespace\__loadI32((($l1 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
namespace\__storeI32((($l16 + $l8) & 0xFFFFFFFF), $t32);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
B137:
$l5 = (namespace\__loadI32($l16));
$l8 = ($l16 + 4) & 0xFFFFFFFF;
$t34 = namespace\__loadI32($l8);
$l1 = ($l5 + $t34) & 0xFFFFFFFF;
if ((($l1 < $l5))) { goto B153; }
namespace\__storeI32($l16, $l1);
$l15 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l18 = (((1 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : 1;
$l7 = 0;
$l19 = 2;
$l5 = 1;
$l20 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l20))) { goto B176; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B181; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B172; }
$t39 = namespace\__loadI32((($l16 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = (namespace\__loadI32((($l16 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($t39 >= $l1))) { goto B180; }
B181:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B173; }
$l1 = ($l16 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l8, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
namespace\__storeI32($l1, $l5);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
goto B179;
B180:
namespace\__storeI32($l8, $l1);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
B179:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B205; }
if (((($l7 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B208; }
$l1 = (namespace\__loadI32((($l16 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
goto B171;
B208:
$t47 = namespace\__loadI32((($l16 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = (namespace\__loadI32((($l16 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($t47 >= $l1))) { goto B171; }
B205:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B174; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l13 = ($l16 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($l1 + $t52) & 0xFFFFFFFF;
if ((($l14 < $l1))) { goto B175; }
namespace\__storeI32($l8, $l14);
namespace\__storeI32($l13, $l5);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
goto B170;
B176:
$l5 = 0;
$l19 = (\is_int($v64 = $l6 + -2) ? $v64 : namespace\__add64($l6, -2));
namespace\__storeI32((($l16 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
if (((($l6 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B242; }
$l8 = ((((($l10 << (2 & 31)) & 0xFFFFFFFF) + $l16) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
$l7 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B240; }
$l1 = ((namespace\__loadI32((($l16 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) + 1) & 0xFFFFFFFF;
if ((($l1 === 0))) { goto B241; }
namespace\__storeI32($l8, $l1);
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
if ((($l6 !== $l7))) { continue 1; }
break;
}
B242:
$l7 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 < 1))) { goto B274; }
$l8 = ($l16 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l21 = (($l19 < -1)) ? $l19 : -1;
$l18 = (\is_int($v64 = $l19 - $l21) ? $v64 : namespace\__sub64($l19, $l21));
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 >= 0))) { goto B283; }
$l19 = $l21;
goto B271;
B283:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B272; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === $l5))) { goto B291; }
$l18 = $l20;
goto B271;
B291:
$l22 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
if ((($l22 < $l20))) { goto B273; }
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
$l20 = $l22;
continue 1;
}
B274:
if ((((namespace\__loadI32($l16)) > $l3))) { goto B308; }
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B316; }
$l5 = (namespace\__loadI32((($l12 + $l8) & 0xFFFFFFFF)));
if ((($l5 < $l11))) { goto B315; }
namespace\f48(1610894844, 405);
namespace\__trap();
B316:
namespace\f85($l17 & 4294967295);
if ((((namespace\__loadI64($l4 + 40)) === 0))) { goto B56; }
namespace\f85($l12);
goto B56;
B315:
$t73 = namespace\__loadI32((($l16 + $l8) & 0xFFFFFFFF));
namespace\__storeI328((($l9 + $l5) & 0xFFFFFFFF), $t73);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
B308:
$l22 = (namespace\f267(64, 4, 3221789689));
$l13 = ($l22 & 0xFFFFFFFF);
$l7 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B345; }
$l8 = (namespace\__loadI32($l16));
$l8 = ($l13 + ((((($l8 < 63)) ? $l8 : 63) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ((namespace\__loadI32($l8)) + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B344; }
namespace\__storeI32($l8, $l5);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l16 = ($l16 + 4) & 0xFFFFFFFF;
continue 1;
}
B345:
namespace\f85($l17 & 4294967295);
$l20 = $l3;
$l7 = (\is_int($v64 = $l20 + -63) ? $v64 : namespace\__add64($l20, -63));
$l16 = ($l13 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = ($l16 + 4) & 0xFFFFFFFF;
$l18 = (($l3 + 1) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 !== 0))) { goto B374; }
$l8 = ($l13 + 4) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === -1))) { goto B371; }
$t81 = namespace\__loadI6432U($l8);
$l19 = namespace\__add64($l15, ($t81 << ($l7 & 63)));
if (((($l19 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B370; }
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l15 = $l19;
continue 1;
}
B374:
$l5 = (namespace\__loadI32($l16));
$t84 = namespace\__loadI32($l8);
$l1 = ($l5 + $t84) & 0xFFFFFFFF;
if ((($l1 < $l5))) { goto B369; }
namespace\__storeI32($l16, $l1);
namespace\__storeI32($l8, 0);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
B371:
$l19 = 1 << ($l20 & 63);
$l20 = (($l3 + 4294967295) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 !== $l19))) { goto B413; }
$l16 = ($l12 + 4294967292) & 0xFFFFFFFF;
$l7 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l18))) { goto B418; }
$l15 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l8 = ($l16 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = ($l7 & 0xFFFFFFFF);
$l7 = (namespace\__loadI6432U((($l13 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l7 === 0))) === 0))) { goto B431; }
$l7 = $l15;
continue 2;
B431:
if ((($l6 === 0))) { goto B437; }
$l5 = (namespace\__loadI32($l8));
if ((($l5 >= $l11))) { goto B419; }
namespace\__storeI328((($l9 + $l5) & 0xFFFFFFFF), $l1);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
continue 1;
B437:
break;
}
break;
}
namespace\f45(1610894844, 602);
namespace\__trap();
B419:
namespace\f48(1610894844, 605);
namespace\__trap();
B418:
namespace\f85($l22 & 4294967295);
if ((((namespace\__loadI64($l4 + 40)) === 0))) { goto B56; }
namespace\f85($l12);
goto B56;
B413:
$l8 = (namespace\__loadI32($l16));
$l5 = ($l8 + 4294967295) & 0xFFFFFFFF;
if ((($l5 > $l8))) { goto B467; }
namespace\__storeI32($l16, $l5);
$l8 = $l16;
$l7 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B476; }
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l5 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l1 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l8 = $l1;
$l5 = (namespace\__loadI32($l5));
if ((($l5 === 0))) { continue 1; }
break;
}
namespace\__storeI32($l1, ($l5 + 4294967295) & 0xFFFFFFFF);
$l5 = ($l1 + 4) & 0xFFFFFFFF;
$l8 = (namespace\__loadI32($l5));
$l1 = ($l8 + 2) & 0xFFFFFFFF;
if ((($l1 < $l8))) { goto B410; }
namespace\__storeI32($l5, $l1);
B476:
$l7 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
if (((($l15 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B409; }
$l15 = $l7;
continue 1;
B467:
break;
}
namespace\f45(1610894844, 517);
namespace\__trap();
B410:
namespace\f45(1610894844, 558);
namespace\__trap();
B409:
namespace\f45(1610894844, 576);
namespace\__trap();
B370:
namespace\f45(1610894844, 487);
namespace\__trap();
B369:
namespace\f45(1610894844, 464);
namespace\__trap();
B344:
namespace\f45(1610894844, 445);
namespace\__trap();
B273:
namespace\f45(1610894844, 343);
namespace\__trap();
B272:
namespace\f48(1610894844, 335);
namespace\__trap();
B271:
$l8 = ($l16 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 <= $l18))) { goto B534; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B533; }
namespace\__storeI32($l8, $l5);
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
continue 1;
}
B534:
if ((((namespace\__add64($l18, 4611686018427387904)) <= -1))) { goto B268; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B267; }
$l7 = $l18 << (1 & 63);
continue 1;
B533:
break;
}
namespace\f48(1610894844, 360);
namespace\__trap();
B268:
namespace\f45(1610894844, 381);
namespace\__trap();
B267:
namespace\f45(1610894844, 386);
namespace\__trap();
B241:
namespace\f45(1610894844, 281);
namespace\__trap();
B240:
namespace\f48(1610894844, 282);
namespace\__trap();
B175:
namespace\f45(1610894844, 215);
namespace\__trap();
B174:
namespace\f48(1610894844, 219);
namespace\__trap();
B173:
namespace\f48(1610894844, 167);
namespace\__trap();
B172:
namespace\f48(1610894844, 156);
namespace\__trap();
B171:
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l1 = ($l13 + $l1) & 0xFFFFFFFF;
if ((($l1 >= $l13))) { goto B585; }
namespace\f45(1610894844, 238);
namespace\__trap();
B585:
namespace\__storeI32($l8, $l1);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
B170:
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
continue 1;
}
B153:
namespace\f45(1610894844, 128);
namespace\__trap();
B136:
namespace\f48(1610894844, 118);
namespace\__trap();
B97:
namespace\f48(1610894844, 74);
namespace\__trap();
B96:
namespace\f48(1610894844, 60);
namespace\__trap();
B95:
namespace\__storeI32((($l12 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l14);
$l13 = ($l13 + 4) & 0xFFFFFFFF;
$l7 = $l15;
continue 1;
}
B57:
namespace\f48(1610894844, 41);
namespace\__trap();
B56:
namespace\__store24($l0, $l2, $l2, $l9);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
