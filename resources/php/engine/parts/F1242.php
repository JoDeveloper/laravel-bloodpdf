<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1242 {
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
$l49 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((($l3 ^ \PHP_INT_MIN) < (14 ^ \PHP_INT_MIN)))) { goto B53; }
if ((((namespace\__loadI328U($l2)) !== 71))) { goto B53; }
if ((((namespace\__loadI328U((($l2 + 1) & 0xFFFFFFFF))) !== 73))) { goto B53; }
if ((((namespace\__loadI328U((($l2 + 2) & 0xFFFFFFFF))) !== 70))) { goto B53; }
if ((((namespace\__loadI328U((($l2 + 3) & 0xFFFFFFFF))) === 56))) { goto B52; }
B53:
namespace\__store24($l0 + 8, 0, 18, 1054120);
goto B51;
B52:
$l5 = (namespace\__loadI328S((($l2 + 10) & 0xFFFFFFFF)));
if (((($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) <= namespace\__s32(4294967295)))) { goto B76; }
$l6 = 13;
$l7 = 0;
$l8 = 0;
goto B75;
B76:
$l9 = 1;
$l8 = 13;
$l7 = 3 << ((((($l5 & 7) + 1) & 0xFFFFFFFF)) & 63);
$l6 = (\is_int($v64 = $l7 + 13) ? $v64 : namespace\__add64($l7, 13));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B75; }
namespace\__store24($l0 + 8, 0, 28, 1057793);
goto B50;
B75:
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
if ((($l14 === $l15))) { goto B102; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328U($l5));
if ((($l9 === 59))) { goto B102; }
if ((($l9 === 44))) { goto B107; }
$l6 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
if ((($l9 !== 33))) { continue 1; }
break;
}
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B102; }
$l14 = (\is_int($v64 = $l15 + 2) ? $v64 : namespace\__add64($l15, 2));
if ((((namespace\__loadI328U((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 249))) { goto B128; }
if ((namespace\__ltu64($l3, ((\is_int($v64 = $l15 + 7) ? $v64 : namespace\__add64($l15, 7)))))) { goto B128; }
if ((((namespace\__loadI328U((($l2 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF))) < 4))) { goto B128; }
$l13 = (namespace\__loadI328U((($l5 + 6) & 0xFFFFFFFF)));
$l12 = (namespace\__loadI328U((($l5 + 3) & 0xFFFFFFFF)));
B128:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l14 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B144; }
$l6 = $l14;
continue 2;
B144:
$l6 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l15 = (namespace\__loadI648U((($l2 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l14 = (\is_int($v64 = $l6 + $l15) ? $v64 : namespace\__add64($l6, $l15));
if ((($l15 === 0))) { continue 2; }
continue 1;
}
B107:
break;
}
$l6 = (\is_int($v64 = $l15 + 10) ? $v64 : namespace\__add64($l15, 10));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B161; }
namespace\__store24($l0 + 8, 0, 30, 1053450);
goto B51;
B161:
$l16 = (F1254::run($l2, $l3, (\is_int($v64 = $l15 + 5) ? $v64 : namespace\__add64($l15, 5))));
$l11 = (F1254::run($l2, $l3, (\is_int($v64 = $l15 + 7) ? $v64 : namespace\__add64($l15, 7))));
if (((((((16384 - $l11) & 0xFFFFFFFF) | ((16384 - $l16) & 0xFFFFFFFF)) & 65535) > 16383))) { goto B174; }
$l17 = $l11 & 65535;
$l18 = $l16 & 65535;
$l19 = (\is_int($v64 = $l17 * $l18) ? $v64 : namespace\__mul64($l17, $l18));
if (((($l19 ^ \PHP_INT_MIN) < (67108865 ^ \PHP_INT_MIN)))) { goto B173; }
B174:
namespace\__store24($l0 + 8, 0, 22, 1052887);
goto B51;
B173:
$l20 = (namespace\__loadI328S((($l5 + 9) & 0xFFFFFFFF)));
if (((($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20) <= namespace\__s32(4294967295)))) { goto B192; }
$l6 = $l6;
goto B191;
B192:
$l9 = 1;
$l8 = $l6;
$l7 = 3 << ((((($l20 & 7) + 1) & 0xFFFFFFFF)) & 63);
$l6 = (\is_int($v64 = $l7 + $l6) ? $v64 : namespace\__add64($l7, $l6));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B191; }
namespace\__store24($l0 + 8, 0, 27, 1057765);
goto B50;
B191:
if (((($l7 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B213; }
if (((($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B212; }
B213:
namespace\__store24($l0 + 8, 0, 35, 1060481);
goto B51;
B212:
$l21 = (namespace\__loadI328U((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((((($l21 + 4294967287) & 0xFFFFFFFF) & 255) > 248))) { goto B225; }
namespace\__store24($l0 + 8, 0, 25, 1057489);
goto B51;
B225:
$l22 = $l16 & 65535;
$l23 = $l11 & 65535;
namespace\__zero24($l4 + 8);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B242; }
$l15 = (namespace\__loadI648U((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l15 === 0))) { goto B242; }
$l14 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l6 = (\is_int($v64 = $l14 + $l15) ? $v64 : namespace\__add64($l14, $l15));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B251; }
if ((((namespace\__loadI64($l4 + 24)) === 0))) { goto B256; }
namespace\f85((namespace\__loadI6432U($l4 + 8)));
B256:
namespace\__store24($l0 + 8, 0, 27, 1056140);
goto B51;
B251:
F213::run(($l4 + 8) & 0xFFFFFFFF, ($l2 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l15);
continue 1;
}
B242:
$l24 = (namespace\__loadI64($l4 + 24));
$l25 = (namespace\__loadI32($l4 + 8));
if ((namespace\__ltu64((namespace\__mul64($l19, (($l12 & 1) ? 4 : 3))), 8388609))) { goto B277; }
if ((($l24 === 0))) { goto B280; }
namespace\f85($l25);
B280:
namespace\__store24($l0 + 8, 0, 42, 1051529);
goto B51;
B277:
$l15 = (namespace\__loadI64($l4 + 16));
$l26 = (int)(($l19 === 0));
if ((($l26 === 0))) { goto B294; }
$l27 = 0;
goto B293;
B294:
$l27 = ((namespace\f268($l19, 1, 1480994017)) & 0xFFFFFFFF);
B293:
$l28 = (namespace\f268(4096, 2, 1480994017));
$l29 = (namespace\f268(4096, 1, 1480994017));
$l30 = (1 << ($l21 & 31)) & 0xFFFFFFFF;
$l14 = $l30;
$l6 = 0;
$l31 = (namespace\f268(4096, 1, 1480994017));
$l32 = ($l29 & 0xFFFFFFFF);
$l9 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 !== $l6))) { goto B318; }
$l33 = ($l30 + 1) & 0xFFFFFFFF;
$l34 = ($l31 & 0xFFFFFFFF);
$l35 = ($l28 & 0xFFFFFFFF);
$l9 = 0;
$l36 = 0;
$l37 = 0;
$l5 = 65535;
$l6 = 0;
$l11 = 0;
$l38 = ($l30 + 2) & 0xFFFFFFFF;
$l39 = $l38;
$l40 = ($l21 + 1) & 0xFFFFFFFF;
$l41 = $l40;
goto B315;
B318:
namespace\__storeI648($l9, $l6);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B315:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l36 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B353; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = $l41;
$l42 = $l39;
$l43 = $l5;
$l5 = ($l25 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l44 = (int)(($l9 >= $l21));
if (($l44)) { goto B364; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B364; }
if ((($l9 >= 32))) { goto B350; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l11 = (((namespace\__loadI328U($l5)) << ($l9 & 31)) & 0xFFFFFFFF) | $l11;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
B364:
if (($l44)) { goto B382; }
namespace\f85($l31 & 4294967295);
namespace\f85($l29 & 4294967295);
namespace\f85($l28 & 4294967295);
if (((((int)(($l24 === 0))) === 0))) { goto B352; }
goto B351;
B382:
if ((($l21 >= 32))) { goto B349; }
$l9 = ($l9 - $l21) & 0xFFFFFFFF;
$l45 = (1 << ($l21 & 31)) & 0xFFFFFFFF;
$l44 = $l11 & (($l45 + 4294967295) & 0xFFFFFFFF);
$l5 = 65535;
$l46 = $l11 >> ($l21 & 31);
$l11 = $l46;
$l39 = $l38;
$l41 = $l40;
if ((($l44 === $l30))) { continue 1; }
break;
}
if ((($l44 !== $l33))) { goto B406; }
namespace\f85($l31 & 4294967295);
namespace\f85($l29 & 4294967295);
namespace\f85($l28 & 4294967295);
if (((((int)(($l24 === 0))) === 0))) { goto B352; }
goto B351;
B406:
$l14 = 0;
$l11 = $l44;
if ((($l44 < $l42))) { goto B418; }
if ((($l43 === 65535))) { goto B422; }
if ((($l44 === $l42))) { goto B421; }
B422:
namespace\f85($l31 & 4294967295);
namespace\f85($l29 & 4294967295);
namespace\f85($l28 & 4294967295);
if (((((int)(($l24 === 0))) === 0))) { goto B352; }
goto B351;
B421:
namespace\__storeI328($l34, $l37);
$l14 = 1;
$l11 = $l43;
B418:
$l5 = ($l34 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 < $l30))) { goto B440; }
if ((((4094 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B440; }
if ((($l11 >= 4096))) { goto B348; }
namespace\__storeI328($l5, (namespace\__loadI328U((($l32 + $l11) & 0xFFFFFFFF))));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l11 = (namespace\__loadI3216U((($l35 + (($l11 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
continue 1;
}
B440:
if ((($l11 >= 4096))) { goto B347; }
$l37 = (namespace\__loadI328U((($l32 + $l11) & 0xFFFFFFFF)));
namespace\__storeI328($l5, $l37);
$l11 = ($l27 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l47 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l48 = namespace\__add64(((\is_int($v64 = $l36 + $l47) ? $v64 : namespace\__add64($l36, $l47))), 1);
if ((($l14 === $l47))) { goto B465; }
if ((!(($l48 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B465; }
namespace\__storeI328($l11, (namespace\__loadI328U($l5)));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l47 = (\is_int($v64 = $l47 + 1) ? $v64 : namespace\__add64($l47, 1));
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
B465:
$l5 = $l44;
$l36 = $l48;
$l11 = $l46;
$l39 = $l42;
$l41 = $l21;
if ((($l43 === 65535))) { continue 1; }
$l5 = $l44;
$l36 = $l48;
$l11 = $l46;
$l39 = $l42;
$l41 = $l21;
if ((($l42 > 4095))) { continue 1; }
namespace\__storeI3216((($l35 + (($l42 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l43);
namespace\__storeI328((($l32 + $l42) & 0xFFFFFFFF), $l37);
$l39 = ($l42 + 1) & 0xFFFFFFFF;
$l41 = ($l21 + (((int)(($l21 < 12))) & ((int)(($l39 === $l45))))) & 0xFFFFFFFF;
$l5 = $l44;
$l36 = $l48;
$l11 = $l46;
continue 1;
}
B353:
namespace\f85($l31 & 4294967295);
namespace\f85($l29 & 4294967295);
namespace\f85($l28 & 4294967295);
if ((($l24 === 0))) { goto B351; }
B352:
namespace\f85($l25);
B351:
$l25 = $l20 & 64;
$l29 = 0;
if ((($l26 === 0))) { goto B518; }
$l39 = 0;
$l49 = 0;
goto B517;
B518:
$l49 = (\is_int($v64 = $l19 * 3) ? $v64 : namespace\__mul64($l19, 3));
$l39 = ((namespace\f268($l49, 1, 1480994017)) & 0xFFFFFFFF);
if (($l12 & 1)) { goto B516; }
B517:
$l42 = 0;
$l19 = 0;
goto B515;
B516:
$l42 = ((F293::run($l19, 1, 1480994017)) & 0xFFFFFFFF);
$l9 = ($l19 & 0xFFFFFFFF);
if ((($l9 === 0))) { goto B515; }
namespace\__fill($__bloodpdfEngineM, $l42, 255, $l9);
B515:
$l31 = ($l25) ? 4 : 1;
$l16 = $l16 & 65535;
$l7 = (\is_int($v64 = $l8 + $l7) ? $v64 : namespace\__add64($l8, $l7));
$l48 = 0;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === $l31))) { goto B342; }
$l47 = 0;
$l24 = 1;
if ((($l25 === 0))) { goto B553; }
$l9 = ($l29 & 0xFFFFFFFF);
$l24 = (namespace\__loadI648U((($l9 + 1220628) & 0xFFFFFFFF)));
$l47 = (namespace\__loadI648U((($l9 + 1220624) & 0xFFFFFFFF)));
B553:
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l28 = (\is_int($v64 = $l18 * $l24) ? $v64 : namespace\__mul64($l18, $l24));
$l41 = namespace\__mul32($l16, (($l24 & 0xFFFFFFFF)));
$l21 = namespace\__mul32($l16, (($l47 & 0xFFFFFFFF)));
$l36 = namespace\__add64(((\is_int($v64 = $l18 * $l47) ? $v64 : namespace\__mul64($l18, $l47))), -1);
$l44 = ($l27 + (namespace\__mul32($l16, (($l48 & 0xFFFFFFFF))))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l47 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { continue 2; }
if ((!(($l48 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { continue 2; }
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l6 & 0xFFFFFFFF);
$l5 = ($l44 + $l9) & 0xFFFFFFFF;
$l9 = ($l39 + (namespace\__mul32((($l21 + $l9) & 0xFFFFFFFF), 3))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l6))) { goto B580; }
$l11 = (namespace\__loadI328U($l5));
$l15 = namespace\__add64((namespace\__mul64(($l11 & 255), 3)), $l8);
$l14 = (\is_int($v64 = $l15 + 2) ? $v64 : namespace\__add64($l15, 2));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B585; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B346; }
namespace\__storeI328($l9, (namespace\__loadI328U((($l2 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF))));
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B345; }
$t103 = namespace\__loadI328U((($l2 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF));
namespace\__storeI328((($l9 + 1) & 0xFFFFFFFF), $t103);
if ((!(($l14 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B344; }
$t105 = namespace\__loadI328U((($l2 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
namespace\__storeI328((($l9 + 2) & 0xFFFFFFFF), $t105);
B585:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 3) & 0xFFFFFFFF;
if (((($l12 & ((int)((($l11 & 255) === ($l13 & 255))))) !== 1))) { continue 1; }
break;
}
$l15 = (\is_int($v64 = $l36 + $l6) ? $v64 : namespace\__add64($l36, $l6));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B343; }
namespace\__storeI328((($l42 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
$l30 = 1;
continue 1;
B580:
break;
}
$l44 = ($l44 + $l16) & 0xFFFFFFFF;
$l21 = ($l21 + $l41) & 0xFFFFFFFF;
$l36 = (\is_int($v64 = $l36 + $l28) ? $v64 : namespace\__add64($l36, $l28));
$l48 = (\is_int($v64 = $l48 + 1) ? $v64 : namespace\__add64($l48, 1));
$l47 = (\is_int($v64 = $l47 + $l24) ? $v64 : namespace\__add64($l47, $l24));
continue 1;
}
break;
}
B350:
F47::run(740497008, 519);
namespace\__trap();
B349:
F47::run(740497008, 549);
namespace\__trap();
B348:
namespace\f48(740497008, 640);
namespace\__trap();
B347:
namespace\f48(740497008, 661);
namespace\__trap();
B346:
namespace\f48(740497008, 853);
namespace\__trap();
B345:
namespace\f48(740497008, 864);
namespace\__trap();
B344:
namespace\f48(740497008, 877);
namespace\__trap();
B343:
namespace\f48(740497008, 890);
namespace\__trap();
B342:
if (($l26)) { goto B656; }
namespace\f85($l27);
B656:
if (((($l30 & 1) === 0))) { goto B662; }
$l2 = $l42;
goto B661;
B662:
$l9 = (int)(($l19 === 0));
$l2 = 0;
$l19 = 0;
if (($l9)) { goto B661; }
namespace\f85($l42);
B661:
namespace\__zero24($l10);
namespace\__storeI32($l0 + 80, $l1);
namespace\__storeI32($l0 + 88, $l23);
namespace\__storeI32($l0 + 84, $l22);
namespace\__storeI3216($l0 + 96, 257);
$l9 = 0;
namespace\__storeI3216($l0 + 102, 0);
namespace\__storeI32($l0 + 98, 134217728);
namespace\__store24($l0 + 32, $l19, $l19, $l2);
namespace\__store24($l0 + 8, $l49, $l49, $l39);
namespace\__storeI32($l0 + 92, 0);
goto B50;
B102:
namespace\__store24($l0 + 8, 0, 27, 1058394);
B51:
$l9 = 1;
B50:
namespace\__storeI328($l0, $l9);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
