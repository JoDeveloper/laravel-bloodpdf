<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1413 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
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
$l23 = 0;
$l24 = 0;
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
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((($l3 ^ \PHP_INT_MIN) < (14 ^ \PHP_INT_MIN)))) { goto B52; }
if ((((namespace\__loadI328U($l2)) !== 71))) { goto B52; }
if ((((namespace\__loadI328U((($l2 + 1) & 0xFFFFFFFF))) !== 73))) { goto B52; }
if ((((namespace\__loadI328U((($l2 + 2) & 0xFFFFFFFF))) !== 70))) { goto B52; }
if ((((namespace\__loadI328U((($l2 + 3) & 0xFFFFFFFF))) === 56))) { goto B51; }
B52:
namespace\__store24($l0 + 8, 0, 18, 1054237);
goto B50;
B51:
$l5 = (namespace\__loadI328S((($l2 + 10) & 0xFFFFFFFF)));
if (((($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) <= namespace\__s32(4294967295)))) { goto B75; }
$l6 = 13;
$l7 = 0;
$l8 = 0;
goto B74;
B75:
$l9 = 1;
$l8 = 13;
$l7 = 3 << ((((($l5 & 7) + 1) & 0xFFFFFFFF)) & 63);
$l6 = (\is_int($v64 = $l7 + 13) ? $v64 : namespace\__add64($l7, 13));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B74; }
namespace\__store24($l0 + 8, 0, 28, 1058079);
goto B49;
B74:
$l10 = ($l0 + 56) & 0xFFFFFFFF;
$l11 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l12 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = ((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l3;
$l5 = ($l11 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = $l6;
if ((($l14 === $l15))) { goto B101; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328U($l5));
if ((($l9 === 59))) { goto B101; }
if ((($l9 === 44))) { goto B106; }
$l6 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
if ((($l9 !== 33))) { continue 1; }
break;
}
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B101; }
$l14 = (\is_int($v64 = $l15 + 2) ? $v64 : namespace\__add64($l15, 2));
if ((((namespace\__loadI328U((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 249))) { goto B127; }
if ((namespace\__ltu64($l3, ((\is_int($v64 = $l15 + 7) ? $v64 : namespace\__add64($l15, 7)))))) { goto B127; }
if ((((namespace\__loadI328U((($l2 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF))) < 4))) { goto B127; }
$l12 = (namespace\__loadI328U((($l5 + 3) & 0xFFFFFFFF))) & 1;
$l13 = (namespace\__loadI328U((($l5 + 6) & 0xFFFFFFFF)));
B127:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l14 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B143; }
$l6 = $l14;
continue 2;
B143:
$l6 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l15 = (namespace\__loadI648U((($l2 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l14 = (\is_int($v64 = $l6 + $l15) ? $v64 : namespace\__add64($l6, $l15));
if ((($l15 === 0))) { continue 2; }
continue 1;
}
B106:
break;
}
$l6 = (\is_int($v64 = $l15 + 10) ? $v64 : namespace\__add64($l15, 10));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B160; }
namespace\__store24($l0 + 8, 0, 30, 1053567);
goto B50;
B160:
$l16 = (F1425::run($l2, $l3, (\is_int($v64 = $l15 + 5) ? $v64 : namespace\__add64($l15, 5))));
$l11 = (F1425::run($l2, $l3, (\is_int($v64 = $l15 + 7) ? $v64 : namespace\__add64($l15, 7))));
if (((((((16384 - $l11) & 0xFFFFFFFF) | ((16384 - $l16) & 0xFFFFFFFF)) & 65535) > 16383))) { goto B173; }
$l17 = $l11 & 65535;
$l18 = $l16 & 65535;
$l19 = (\is_int($v64 = $l17 * $l18) ? $v64 : namespace\__mul64($l17, $l18));
if (((($l19 ^ \PHP_INT_MIN) < (67108865 ^ \PHP_INT_MIN)))) { goto B172; }
B173:
namespace\__store24($l0 + 8, 0, 22, 1052995);
goto B50;
B172:
$l20 = (namespace\__loadI328S((($l5 + 9) & 0xFFFFFFFF)));
if (((($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20) <= namespace\__s32(4294967295)))) { goto B191; }
$l6 = $l6;
goto B190;
B191:
$l9 = 1;
$l8 = $l6;
$l7 = 3 << ((((($l20 & 7) + 1) & 0xFFFFFFFF)) & 63);
$l6 = (\is_int($v64 = $l7 + $l6) ? $v64 : namespace\__add64($l7, $l6));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B190; }
namespace\__store24($l0 + 8, 0, 27, 1058051);
goto B49;
B190:
if (((($l7 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B212; }
if (((($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B211; }
B212:
namespace\__store24($l0 + 8, 0, 35, 1060867);
goto B50;
B211:
$l21 = (namespace\__loadI328U((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((((($l21 + 4294967287) & 0xFFFFFFFF) & 255) > 248))) { goto B224; }
namespace\__store24($l0 + 8, 0, 25, 1057763);
goto B50;
B224:
$l9 = 1;
if ((namespace\__ltu64((namespace\__mul64($l19, (($l12 & 1) ? 5 : 4))), 8388609))) { goto B236; }
namespace\__store24($l0 + 8, 0, 42, 1051563);
goto B49;
B236:
$l22 = $l16 & 65535;
$l23 = $l11 & 65535;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
namespace\__zero24($l4 + 24);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B251; }
$l15 = (namespace\__loadI648U((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l15 === 0))) { goto B251; }
$l14 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l6 = (\is_int($v64 = $l14 + $l15) ? $v64 : namespace\__add64($l14, $l15));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B260; }
if ((((namespace\__loadI64($l4 + 40)) === 0))) { goto B265; }
namespace\f80((namespace\__loadI6432U($l4 + 24)));
B265:
namespace\__store24($l0 + 8, 0, 27, 1056324);
goto B50;
B260:
namespace\f205(($l4 + 24) & 0xFFFFFFFF, ($l2 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l15);
continue 1;
}
B251:
$l6 = 0;
$l24 = (namespace\__loadI64($l4 + 40));
$l25 = (namespace\__loadI32($l4 + 24));
$l15 = (namespace\__loadI64($l4 + 32));
if ((($l15 !== 0))) { goto B287; }
if ((($l24 === 0))) { goto B292; }
namespace\f80($l25);
B292:
namespace\__store24($l0 + 8, 0, 20, 1060903);
goto B50;
B287:
$l14 = (namespace\__ltu64(((($l19 >> 4) & 1152921504606846975)), $l15)) ? $l19 : ($l15 << (4 & 63));
$l14 = (((4096 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : 4096;
namespace\f93($l4, ((($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN))) ? $l14 : $l19);
$l26 = (namespace\f266(4096, 2, 1480994017));
$l27 = (namespace\f266(4096, 1, 1480994017));
$l28 = (1 << ($l21 & 31)) & 0xFFFFFFFF;
$l14 = $l28;
$l29 = (namespace\f266(4096, 1, 1480994017));
$l30 = ($l27 & 0xFFFFFFFF);
$l9 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 !== $l6))) { goto B319; }
$l31 = ($l28 + 1) & 0xFFFFFFFF;
$l32 = ($l29 & 0xFFFFFFFF);
$l33 = ($l26 & 0xFFFFFFFF);
$l9 = 0;
$l6 = 0;
$l34 = (namespace\__loadI64($l4 + 8));
$l35 = 0;
$l5 = 65535;
$l11 = 0;
$l36 = ($l28 + 2) & 0xFFFFFFFF;
$l37 = $l36;
$l38 = ($l21 + 1) & 0xFFFFFFFF;
$l39 = $l38;
goto B316;
B319:
namespace\__storeI648($l9, $l6);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B316:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = (int)(!(($l34 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)));
if (($l40)) { goto B351; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = $l39;
$l41 = $l37;
$l42 = $l5;
$l5 = ($l25 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l43 = (int)(($l9 >= $l21));
if (($l43)) { goto B363; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B363; }
if ((($l9 >= 32))) { goto B350; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l11 = (((namespace\__loadI328U($l5)) << ($l9 & 31)) & 0xFFFFFFFF) | $l11;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
B363:
if (($l43)) { goto B381; }
namespace\f80($l29 & 4294967295);
namespace\f80($l27 & 4294967295);
namespace\f80($l26 & 4294967295);
if ((($l24 === 0))) { goto B344; }
goto B346;
B381:
if ((($l21 >= 32))) { goto B349; }
$l9 = ($l9 - $l21) & 0xFFFFFFFF;
$l44 = (1 << ($l21 & 31)) & 0xFFFFFFFF;
$l43 = $l11 & (($l44 + 4294967295) & 0xFFFFFFFF);
$l5 = 65535;
$l45 = $l11 >> ($l21 & 31);
$l11 = $l45;
$l37 = $l36;
$l39 = $l38;
if ((($l43 === $l28))) { continue 1; }
break;
}
if ((($l43 !== $l31))) { goto B405; }
namespace\f80($l29 & 4294967295);
namespace\f80($l27 & 4294967295);
namespace\f80($l26 & 4294967295);
if (((((int)(($l24 === 0))) === 0))) { goto B346; }
goto B344;
B405:
$l14 = 0;
$l11 = $l43;
if ((($l43 < $l41))) { goto B417; }
if ((($l42 === 65535))) { goto B421; }
if ((($l43 === $l41))) { goto B420; }
B421:
namespace\f80($l29 & 4294967295);
namespace\f80($l27 & 4294967295);
namespace\f80($l26 & 4294967295);
if ((($l24 === 0))) { goto B344; }
goto B346;
B420:
namespace\__storeI328($l32, $l35);
$l14 = 1;
$l11 = $l42;
B417:
$l5 = ($l32 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 < $l28))) { goto B439; }
if ((((4094 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B439; }
if ((($l11 >= 4096))) { goto B348; }
namespace\__storeI328($l5, (namespace\__loadI328U((($l30 + $l11) & 0xFFFFFFFF))));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l11 = (namespace\__loadI3216U((($l33 + (($l11 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
continue 1;
}
B439:
if ((($l11 >= 4096))) { goto B347; }
$l35 = (namespace\__loadI328U((($l30 + $l11) & 0xFFFFFFFF)));
namespace\__storeI328($l5, $l35);
$l46 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l46))) { goto B463; }
if ((!(($l34 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B463; }
$l11 = (namespace\__loadI328U($l5));
namespace\__storeI328((namespace\f69($l4, 1, 1480994017)), $l11);
$l46 = (\is_int($v64 = $l46 + 1) ? $v64 : namespace\__add64($l46, 1));
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l34 = (namespace\__loadI64($l4 + 8));
continue 1;
}
B463:
$l5 = $l43;
$l11 = $l45;
$l37 = $l41;
$l39 = $l21;
if ((($l42 === 65535))) { continue 1; }
$l5 = $l43;
$l11 = $l45;
$l37 = $l41;
$l39 = $l21;
if ((($l41 > 4095))) { continue 1; }
namespace\__storeI3216((($l33 + (($l41 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l42);
namespace\__storeI328((($l30 + $l41) & 0xFFFFFFFF), $l35);
$l37 = ($l41 + 1) & 0xFFFFFFFF;
$l39 = ($l21 + (((int)(($l21 < 12))) & ((int)(($l37 === $l44))))) & 0xFFFFFFFF;
$l5 = $l43;
$l11 = $l45;
continue 1;
}
B351:
namespace\f80($l29 & 4294967295);
namespace\f80($l27 & 4294967295);
namespace\f80($l26 & 4294967295);
if (((((int)(($l24 === 0))) === 0))) { goto B346; }
goto B345;
B350:
F47::run(740497008, 540);
namespace\__trap();
B349:
F47::run(740497008, 570);
namespace\__trap();
B348:
namespace\f48(740497008, 661);
namespace\__trap();
B347:
namespace\f48(740497008, 682);
namespace\__trap();
B346:
namespace\f80($l25);
if ((($l40 === 0))) { goto B344; }
B345:
$l45 = $l20 & 64;
$l29 = 0;
if (((((int)(($l19 === 0))) === 0))) { goto B530; }
$l39 = 0;
$l47 = 0;
goto B529;
B530:
$l47 = (\is_int($v64 = $l19 * 3) ? $v64 : namespace\__mul64($l19, 3));
$l39 = ((namespace\f266($l47, 1, 1480994017)) & 0xFFFFFFFF);
if (($l12 & 1)) { goto B528; }
B529:
$l42 = 0;
$l19 = 0;
goto B527;
B528:
$l42 = ((F265::run($l19, 1, 1480994017)) & 0xFFFFFFFF);
$l9 = ($l19 & 0xFFFFFFFF);
if ((($l9 === 0))) { goto B527; }
namespace\__fill($__bloodpdfEngineM, $l42, 255, $l9);
B527:
$l48 = ($l45) ? 4 : 1;
$l28 = $l16 & 65535;
$l7 = (\is_int($v64 = $l8 + $l7) ? $v64 : namespace\__add64($l8, $l7));
$l41 = (namespace\__loadI32($l4));
$l34 = 0;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === $l48))) { goto B561; }
$l46 = 0;
$l26 = 1;
if ((($l45 === 0))) { goto B571; }
$l9 = ($l29 & 0xFFFFFFFF);
$l26 = (namespace\__loadI648U((($l9 + 1221492) & 0xFFFFFFFF)));
$l46 = (namespace\__loadI648U((($l9 + 1221488) & 0xFFFFFFFF)));
B571:
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l27 = (\is_int($v64 = $l18 * $l26) ? $v64 : namespace\__mul64($l18, $l26));
$l37 = namespace\__mul32($l28, (($l34 & 0xFFFFFFFF)));
$l20 = namespace\__mul32($l28, (($l26 & 0xFFFFFFFF)));
$l43 = namespace\__mul32($l28, (($l46 & 0xFFFFFFFF)));
$l24 = namespace\__add64(((\is_int($v64 = $l18 * $l46) ? $v64 : namespace\__mul64($l18, $l46))), -1);
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l46 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { continue 2; }
if ((!(($l34 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { continue 2; }
$l21 = ($l41 + $l16) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l6 & 0xFFFFFFFF);
$l5 = ($l37 + $l9) & 0xFFFFFFFF;
$l9 = ($l39 + (namespace\__mul32((($l43 + $l9) & 0xFFFFFFFF), 3))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l6))) { goto B601; }
$l11 = (namespace\__loadI328U((($l21 + $l5) & 0xFFFFFFFF)));
$l15 = namespace\__add64((namespace\__mul64(($l11 & 255), 3)), $l8);
$l14 = (\is_int($v64 = $l15 + 2) ? $v64 : namespace\__add64($l15, 2));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B606; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B595; }
namespace\__storeI328($l9, (namespace\__loadI328U((($l2 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF))));
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B564; }
$t107 = namespace\__loadI328U((($l2 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF));
namespace\__storeI328((($l9 + 1) & 0xFFFFFFFF), $t107);
if ((!(($l14 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B563; }
$t109 = namespace\__loadI328U((($l2 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
namespace\__storeI328((($l9 + 2) & 0xFFFFFFFF), $t109);
B606:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 3) & 0xFFFFFFFF;
if (((($l12 & ((int)((($l11 & 255) === ($l13 & 255))))) !== 1))) { continue 1; }
break;
}
$l15 = (\is_int($v64 = $l24 + $l6) ? $v64 : namespace\__add64($l24, $l6));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B562; }
namespace\__storeI328((($l42 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
$l25 = 1;
continue 1;
B601:
break;
}
$l16 = ($l16 + $l28) & 0xFFFFFFFF;
$l43 = ($l43 + $l20) & 0xFFFFFFFF;
$l24 = (\is_int($v64 = $l24 + $l27) ? $v64 : namespace\__add64($l24, $l27));
$l34 = (\is_int($v64 = $l34 + 1) ? $v64 : namespace\__add64($l34, 1));
$l46 = (\is_int($v64 = $l46 + $l26) ? $v64 : namespace\__add64($l46, $l26));
continue 1;
B595:
break;
}
break;
}
namespace\f48(740497008, 877);
namespace\__trap();
B564:
namespace\f48(740497008, 888);
namespace\__trap();
B563:
namespace\f48(740497008, 901);
namespace\__trap();
B562:
namespace\f48(740497008, 914);
namespace\__trap();
B561:
if ((((namespace\__loadI64($l4 + 16)) === 0))) { goto B666; }
namespace\f80($l41);
B666:
if (((($l25 & 1) === 0))) { goto B673; }
$l2 = $l42;
goto B672;
B673:
$l9 = (int)(($l19 === 0));
$l19 = 0;
$l2 = 0;
if (($l9)) { goto B672; }
namespace\f80($l42);
B672:
namespace\__zero24($l10);
namespace\__storeI32($l0 + 80, $l1);
namespace\__storeI32($l0 + 88, $l23);
namespace\__storeI32($l0 + 84, $l22);
namespace\__storeI3216($l0 + 96, 257);
$l9 = 0;
namespace\__storeI3216($l0 + 102, 0);
namespace\__storeI32($l0 + 98, 134217728);
namespace\__store24($l0 + 32, $l19, $l19, $l2);
namespace\__store24($l0 + 8, $l47, $l47, $l39);
namespace\__storeI32($l0 + 92, 0);
goto B49;
B344:
if ((((namespace\__loadI64($l4 + 16)) === 0))) { goto B707; }
namespace\f80((namespace\__loadI6432U($l4)));
B707:
namespace\__store24($l0 + 8, 0, 28, 1060838);
goto B50;
B101:
namespace\__store24($l0 + 8, 0, 27, 1058694);
B50:
$l9 = 1;
B49:
namespace\__storeI328($l0, $l9);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
