<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1500 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l18 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l18;
$l19 = 0.0;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l20))) { goto B23; }
$l21 = (\is_int($v64 = $l14 + $l20) ? $v64 : namespace\__add64($l14, $l20));
if (((($l21 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B20; }
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { continue 1; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B21; }
$l22 = ($l21 & 0xFFFFFFFF);
if (((namespace\__loadI328U((($l10 + $l22) & 0xFFFFFFFF))))) { continue 1; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B22; }
if ((((namespace\__loadI328U((($l2 + $l22) & 0xFFFFFFFF))) === 0))) { goto B40; }
$l23 = (namespace\__loadF64((($l4 + (($l22 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
goto B17;
B40:
if (((($l21 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B18; }
namespace\f48(686580903, 37);
namespace\__trap();
B23:
$l19 = $l17 - ($l16 + $l19);
if (((((int)(($l19 > (0.001)))) === 0))) { goto B19; }
$l20 = 0;
$l10 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 !== $l20))) { goto B62; }
$l20 = $l13;
goto B59;
B62:
$l21 = (namespace\__loadI64($l10));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B58; }
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
if ((((namespace\__loadI328U((($l2 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 1))) { continue 1; }
break;
}
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
B59:
namespace\__zero24($l18 + 8);
$l22 = (int)(!(($l20 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)));
$l24 = (int)((($l20 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)));
$l20 = $l13;
$l10 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 !== 0))) { goto B90; }
$l25 = (namespace\__loadI32($l18 + 8));
$l14 = (namespace\__loadI64($l18 + 16));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l19 > (0.001)))) === 0))) { goto B111; }
$l21 = 0;
$l20 = $l14;
$l10 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 0))) { goto B119; }
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$t22 = namespace\__loadI648U($l10);
$l21 = (\is_int($v64 = $l21 + $t22) ? $v64 : namespace\__add64($l21, $t22));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
B119:
if ((($l21 !== 0))) { goto B131; }
$l21 = $l14;
$l15 = $l13;
$l10 = $l12;
$l22 = $l25;
if (($l24 & 1)) { goto B138; }
if (((((int)(((namespace\__loadI64($l18 + 24)) === 0))) === 0))) { goto B110; }
goto B19;
B138:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l21 === 0))) === 0))) { goto B148; }
$l24 = 0;
continue 2;
B148:
if ((($l15 === 0))) { goto B109; }
$l20 = (namespace\__loadI64($l10));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B108; }
$l26 = 1;
$l27 = ($l20 & 0xFFFFFFFF);
if ((((namespace\__loadI328U((($l6 + $l27) & 0xFFFFFFFF))) !== 1))) { goto B161; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B107; }
if (((namespace\__loadI328U((($l2 + $l27) & 0xFFFFFFFF))))) { goto B171; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B170; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B106; }
$l24 = ($l27 << (3 & 31)) & 0xFFFFFFFF;
$l17 = (namespace\__loadF64((($l4 + $l24) & 0xFFFFFFFF)));
$l16 = (namespace\__loadF64((($l0 + $l24) & 0xFFFFFFFF)));
if ((($l17 > $l16))) { goto B168; }
if ((($l16 != $l16))) { goto B168; }
if ((($l17 == $l16))) { goto B169; }
$l17 = $l16;
goto B168;
B171:
if ((!(($l20 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B105; }
$l17 = (namespace\__loadF64((($l4 + (($l27 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
goto B168;
B170:
namespace\f48(686580903, 139);
namespace\__trap();
B169:
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1];
B168:
if ((!(($l20 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B104; }
if ((((namespace\__loadF64((($l8 + (($l27 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) > ($l17 + (0.001))))) { goto B161; }
$l26 = 0;
B161:
namespace\__storeI328($l22, $l26);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l22 = ($l22 + 1) & 0xFFFFFFFF;
continue 1;
}
B131:
$l23 = namespace\__fdiv($l19, (namespace\__u64tof($l21)));
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = ((($l14 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l14;
$l10 = ((($l20 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l20))) { continue 3; }
if ((($l21 === $l20))) { goto B103; }
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l22 = ($l25 + $l10) & 0xFFFFFFFF;
$l27 = ($l10 + 1) & 0xFFFFFFFF;
$l10 = $l27;
if ((((namespace\__loadI328U((($l22 + 1) & 0xFFFFFFFF))) !== 1))) { continue 1; }
break;
}
$l21 = (namespace\__loadI64((($l12 + (($l27 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B102; }
$l10 = ($l21 & 0xFFFFFFFF);
$l22 = ($l2 + $l10) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l22)))) { goto B247; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B246; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B101; }
$l26 = ($l10 << (3 & 31)) & 0xFFFFFFFF;
$l16 = (namespace\__loadF64((($l4 + $l26) & 0xFFFFFFFF)));
$l17 = (namespace\__loadF64((($l0 + $l26) & 0xFFFFFFFF)));
if ((($l16 > $l17))) { goto B244; }
if ((($l17 != $l17))) { goto B244; }
if ((($l16 == $l17))) { goto B245; }
$l16 = $l17;
goto B244;
B247:
if ((!(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B100; }
$l16 = (namespace\__loadF64((($l4 + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
goto B244;
B246:
namespace\f48(686580903, 179);
namespace\__trap();
B245:
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
B244:
if ((!(($l21 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B99; }
$l17 = $l23;
if ((((namespace\__loadI328U((($l6 + $l10) & 0xFFFFFFFF))) !== 1))) { goto B285; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B98; }
$l17 = (namespace\f374((namespace\__loadF64((($l8 + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) - $l16, 0.0, $l23));
if (((((int)(($l17 < $l23))) === 0))) { goto B285; }
namespace\__storeI328((($l25 + $l27) & 0xFFFFFFFF), 0);
B285:
if ((!(($l21 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B97; }
namespace\__storeF64((($l0 + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16 + $l17);
namespace\__storeI328($l22, 0);
$l19 = $l19 - $l17;
continue 1;
}
break;
}
B111:
if ((((namespace\__loadI64($l18 + 24)) === 0))) { goto B19; }
B110:
namespace\f85($l25);
goto B19;
B109:
namespace\f48(686580903, 114);
namespace\__trap();
B108:
namespace\f48(686580903, 123);
namespace\__trap();
B107:
namespace\f48(686580903, 132);
namespace\__trap();
B106:
namespace\f48(686580903, 142);
namespace\__trap();
B105:
namespace\f48(686580903, 135);
namespace\__trap();
B104:
namespace\f48(686580903, 127);
namespace\__trap();
B103:
namespace\f48(686580903, 161);
namespace\__trap();
B102:
namespace\f48(686580903, 172);
namespace\__trap();
B101:
namespace\f48(686580903, 182);
namespace\__trap();
B100:
namespace\f48(686580903, 175);
namespace\__trap();
B99:
namespace\f48(686580903, 187);
namespace\__trap();
B98:
namespace\f48(686580903, 192);
namespace\__trap();
B97:
namespace\f48(686580903, 210);
namespace\__trap();
B90:
$l21 = (namespace\__loadI64($l10));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B354; }
$t77 = namespace\__loadI328U((($l2 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF));
F960::run(($l18 + 8) & 0xFFFFFFFF, $l22 | $t77);
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
B354:
break;
}
namespace\f48(686580903, 72);
namespace\__trap();
B58:
namespace\f48(686580903, 58);
namespace\__trap();
B22:
namespace\f48(686580903, 27);
namespace\__trap();
B21:
namespace\f48(686580903, 19);
namespace\__trap();
B20:
namespace\f45(686580903, 10);
namespace\__trap();
B19:
$__bloodpdfEngineG0 = ($l18 + 32) & 0xFFFFFFFF;
return;
B18:
$l22 = ($l22 << (3 & 31)) & 0xFFFFFFFF;
$l23 = (namespace\__loadF64((($l4 + $l22) & 0xFFFFFFFF)));
$l28 = (namespace\__loadF64((($l0 + $l22) & 0xFFFFFFFF)));
if ((($l23 > $l28))) { goto B17; }
if ((($l28 != $l28))) { goto B17; }
if ((($l23 == $l28))) { goto B394; }
$l23 = $l28;
goto B17;
B394:
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1];
B17:
$l19 = $l19 + $l23;
continue 1;
}
}
}
