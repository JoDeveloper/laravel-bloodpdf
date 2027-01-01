<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1596 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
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
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l1 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (((((F2084::run($l0, $l3)) & 1) === 0))) { goto B36; }
$l4 = (namespace\__loadI64($l1 + 152));
if ((($l4 === 0))) { goto B36; }
if (((namespace\__loadI328U($l1 + 288)))) { goto B36; }
if (((namespace\__loadI328U($l1 + 300)) & 1)) { goto B36; }
if ((((namespace\__loadI328U($l1 + 296)) === 0))) { goto B36; }
$l5 = $l3;
$l6 = (\is_int($v64 = $l5 + -14) ? $v64 : namespace\__add64($l5, -14));
if (((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B35; }
$l7 = (namespace\__loadI64($l0 + 32));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B34; }
$l8 = ($l1 + 293) & 0xFFFFFFFF;
$l9 = ($l1 + 24) & 0xFFFFFFFF;
$l10 = (namespace\__loadI32($l0 + 24));
$l11 = ($l10 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
$l12 = (namespace\__loadF64($l1 + 216));
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l4))) { goto B36; }
$t17 = namespace\__loadI64($l1 + 152);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t17 ^ \PHP_INT_MIN)))) { goto B33; }
$t19 = namespace\__loadI64($l11 + 1216);
$t20 = namespace\__loadI32($l1 + 144);
$l14 = ($l13 & 0xFFFFFFFF);
$l15 = (namespace\__loadI3216U((($t20 + (($l14 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l16 = $l15;
if ((!(($l16 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN)))) { goto B36; }
$t23 = namespace\__loadI64($l11 + 1168);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN)))) { goto B32; }
$l17 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$t25 = namespace\__loadI32($l11 + 1160);
$l18 = ($l15 << (1 & 31)) & 0xFFFFFFFF;
$l19 = (namespace\__loadI3216U((($t25 + $l18) & 0xFFFFFFFF)));
$l20 = (namespace\__loadI64($l0 + 56));
$l3 = 0;
$l21 = (namespace\__loadI32((((namespace\__loadI32($l11 + 1208)) + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l22 = (int)(((($l21 + 4294840320) & 0xFFFFFFFF) < 2816));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 0))) { goto B102; }
$t31 = namespace\__loadI32($l0 + 48);
namespace\__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($t31 + $l3) & 0xFFFFFFFF, 56);
$l5 = (namespace\__loadI64($l2 + 8));
$t33 = namespace\__loadI328U($l1 + 298);
if (($l22 & ($t33 ^ 1))) { goto B113; }
if ((($l5 !== $l6))) { goto B112; }
B113:
if ((!(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B31; }
$l23 = ($l10 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
$l15 = $l19;
if ((($l5 === $l6))) { goto B124; }
$l15 = (F79::run($l23, $l21));
B124:
if (((($l15 & 65535) === 0))) { goto B112; }
$l24 = (namespace\__loadF64($l1 + 232));
$l25 = 0.0;
$t41 = namespace\__loadI64($l1 + 200);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t41 ^ \PHP_INT_MIN)))) { goto B135; }
$t44 = namespace\__loadF32((((namespace\__loadI32($l1 + 192)) + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = namespace\__fdiv(($l24 * $t44), (1000.0));
B135:
$t45 = namespace\__loadF64($l1 + 224);
if (((F2085::run($l9, ($l2 + 8) & 0xFFFFFFFF, $l23, $l15, $l12, $t45 - $l25, $l24, $l8)) & 1)) { goto B111; }
B112:
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l3 = ($l3 + 56) & 0xFFFFFFFF;
continue 1;
B111:
break;
}
$l5 = (namespace\__loadI64($l1 + 8));
if ((($l5 === 0))) { goto B155; }
$l3 = (namespace\__loadI32($l1));
goto B154;
B155:
$l5 = (namespace\__loadI64($l1 + 152));
if (((((int)(($l5 === 0))) === 0))) { goto B165; }
$l3 = 0;
goto B164;
B165:
$l3 = ((namespace\f272($l5, 1, 593243447)) & 0xFFFFFFFF);
B164:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B176; }
namespace\f85((namespace\__loadI6432U($l1)));
B176:
namespace\__store24($l1, $l5, $l5, $l3);
B154:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B30; }
if ((((namespace\__loadI64($l1 + 16)) !== 0))) { goto B190; }
namespace\__store24($l2 + 120, 0, $l5, $l3);
F1338::run(($l2 + 120) & 0xFFFFFFFF, $l5, $l5, 593243447);
$l3 = (namespace\__loadI32($l2 + 120));
$l5 = (namespace\__loadI64($l2 + 128));
namespace\__store24($l1, (namespace\__loadI64($l2 + 136)), $l5, $l3);
B190:
namespace\__storeI328((($l3 + $l14) & 0xFFFFFFFF), 1);
B102:
$t63 = namespace\__loadI64($l11 + 1192);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t63 ^ \PHP_INT_MIN)))) { goto B29; }
$l3 = (namespace\__loadI3216U((((namespace\__loadI32($l11 + 1184)) + $l18) & 0xFFFFFFFF)));
if ((($l3 !== 65535))) { goto B214; }
$l3 = (F708::run($l11, $l19));
B214:
$l24 = 0.0;
$t69 = namespace\__loadI64($l1 + 176);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t69 ^ \PHP_INT_MIN)))) { goto B224; }
$l24 = (namespace\__loadF64((((namespace\__loadI32($l1 + 168)) + (($l14 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B224:
$t73 = namespace\__loadF64($l1 + 248);
$t74 = namespace\__loadF64($l1 + 240);
$t75 = namespace\__loadF64($l1 + 232);
$l24 = $l12 + ($t74 + (namespace\__fdiv((($l24 + ((float)($l3 & 65535))) * $t75), (1000.0))));
$l12 = (($l21 === 32)) ? ($t73 + $l24) : $l24;
$l13 = $l17;
continue 1;
}
B36:
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B241; }
if (($addr = $l1 + 303) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\ord($__bloodpdfEngineM[$addr])) & 1) === 0))) { goto B241; }
$l3 = (namespace\__loadI32($l1 + 280));
if ((($l3 < 14))) { goto B241; }
$l5 = (namespace\__loadI64($l1 + 152));
if ((($l5 === 0))) { goto B241; }
if (((namespace\__loadI328U($l1 + 288)) & 255)) { goto B241; }
if (((((namespace\__loadI328U($l1 + 296)) & 255) === 0))) { goto B241; }
if ((((\abs((namespace\__loadF64($l1 + 272)))) > (0.0001)))) { goto B241; }
if ((((namespace\__loadF64($l1 + 232)) <= (0.0)))) { goto B241; }
$l20 = (\is_int($v64 = $l3 + -14) ? $v64 : namespace\__add64($l3, -14));
$t92 = namespace\__loadI64($l0 + 32);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t92 ^ \PHP_INT_MIN)))) { goto B241; }
$l15 = ((namespace\__loadI32($l0 + 24)) + (namespace\__mul32((($l20 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
if ((((namespace\__loadI3216U($l15 + 768)) === 0))) { goto B241; }
namespace\__zero24($l2 + 120);
namespace\f97(($l2 + 96) & 0xFFFFFFFF, $l5);
namespace\__storeI64($l2 + 88, 0);
$l3 = (namespace\__loadI32($l1 + 144));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B286; }
$t99 = namespace\__loadI6416U($l3);
$l20 = (F2086::run($l15, $t99, ($l2 + 120) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF));
if (((($l20 & 255) !== 1))) { goto B291; }
F1377::run(($l2 + 96) & 0xFFFFFFFF, (((($l20 >> 8) & 72057594037927935)) & 0xFFFFFFFF));
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l3 = ($l3 + 2) & 0xFFFFFFFF;
continue 1;
B291:
break;
}
if ((((namespace\__loadI64($l2 + 112)) === 0))) { goto B304; }
namespace\f85((namespace\__loadI6432U($l2 + 96)));
B304:
$t105 = namespace\__loadI32($l2 + 120);
$t106 = namespace\__loadI64($l2 + 128);
$t107 = namespace\__loadI64($l2 + 136);
F2087::run($t105, $t106, $t107);
goto B241;
B286:
namespace\__zero24($l2 + 64);
if ((((namespace\__loadI328U($l1 + 300)) !== 1))) { goto B320; }
$l6 = (namespace\__loadI64($l1 + 200));
if ((($l6 === 0))) { goto B320; }
$l3 = ((namespace\__loadI32($l1 + 192)) + 8) & 0xFFFFFFFF;
$l5 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B320; }
$l26 = (namespace\__loadF32($l3));
$l20 = (F2086::run($l15, (($l26 > (0.0))) ? ((namespace\__sat_u32($l26))) : 0, ($l2 + 120) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF));
if (((($l20 & 255) !== 1))) { goto B335; }
F1377::run(($l2 + 64) & 0xFFFFFFFF, (((($l20 >> 8) & 72057594037927935)) & 0xFFFFFFFF));
$l5 = (\is_int($v64 = $l5 + 3) ? $v64 : namespace\__add64($l5, 3));
$l3 = ($l3 + 12) & 0xFFFFFFFF;
continue 1;
B335:
break;
}
if ((((namespace\__loadI64($l2 + 80)) === 0))) { goto B349; }
namespace\f85((namespace\__loadI6432U($l2 + 64)));
B349:
if ((((namespace\__loadI64($l2 + 112)) === 0))) { goto B356; }
namespace\f85((namespace\__loadI6432U($l2 + 96)));
B356:
$t123 = namespace\__loadI32($l2 + 120);
$t124 = namespace\__loadI64($l2 + 128);
$t125 = namespace\__loadI64($l2 + 136);
F2087::run($t123, $t124, $t125);
goto B241;
B320:
if ((((namespace\__loadI64($l2 + 128)) !== 0))) { goto B369; }
if ((((namespace\__loadI64($l2 + 80)) === 0))) { goto B373; }
namespace\f85((namespace\__loadI6432U($l2 + 64)));
B373:
if ((((namespace\__loadI64($l2 + 112)) === 0))) { goto B380; }
namespace\f85((namespace\__loadI6432U($l2 + 96)));
B380:
$t134 = namespace\__loadI32($l2 + 120);
$t135 = namespace\__loadI64($l2 + 136);
F2087::run($t134, 0, $t135);
goto B241;
B369:
$t136 = namespace\__loadI32($l1 + 48);
$t137 = namespace\__loadI64($l1 + 56);
$t138 = namespace\__loadI64($l1 + 64);
F2087::run($t136, $t137, $t138);
namespace\__storeI64($l1 + 64, (namespace\__loadI64($l2 + 136)));
namespace\__storeI64($l1 + 56, (namespace\__loadI64($l2 + 128)));
namespace\__storeI64($l1 + 48, (namespace\__loadI64($l2 + 120)));
$l3 = ($l1 + 72) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l1 + 88)) === 0))) { goto B403; }
namespace\f85((namespace\__loadI6432U($l3)));
B403:
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l2 + 112)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l2 + 104)));
namespace\__storeI64($l3, (namespace\__loadI64($l2 + 96)));
$l3 = ($l1 + 96) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l1 + 112)) === 0))) { goto B417; }
namespace\f85((namespace\__loadI6432U($l3)));
B417:
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l2 + 80)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l2 + 72)));
namespace\__storeI64($l3, (namespace\__loadI64($l2 + 64)));
B241:
$__bloodpdfEngineG0 = ($l2 + 144) & 0xFFFFFFFF;
return;
B35:
namespace\f45(296621723, 25);
namespace\__trap();
B34:
namespace\f48(296621723, 31);
namespace\__trap();
B33:
namespace\f48(296621723, 45);
namespace\__trap();
B32:
namespace\f48(296621723, 65);
namespace\__trap();
B31:
namespace\f48(296621723, 98);
namespace\__trap();
B30:
namespace\f48(296621723, 169);
namespace\__trap();
B29:
namespace\f48(296621723, 179);
namespace\__trap();
}
}
