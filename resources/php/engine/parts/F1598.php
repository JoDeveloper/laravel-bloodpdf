<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1598 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
if (($l9 & 1)) { goto B24; }
$l14 = ((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l3;
$l15 = ((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l4;
$l16 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 !== $l4))) { goto B32; }
$l4 = $l15;
goto B22;
B32:
if ((($l14 === $l4))) { goto B23; }
if ((((namespace\__loadI32($l16)) !== 32))) { goto B22; }
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B24:
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B21; }
$l7 = (namespace\__loadF64($l8 + 2832));
$l16 = (namespace\f74($l13, 48, 384703843));
namespace\__storeI64($l16 + 4, 0);
namespace\__storeI32($l16, 1097352);
namespace\__storeI64($l16 + 12, 0);
namespace\__storeI64($l16 + 20, 0);
namespace\__storeI32($l16 + 28, 0);
namespace\__storeI328($l16 + 41, ($l11 ^ 4294967295) & 1);
namespace\__storeI328($l16 + 40, $l11 & 1);
namespace\__storeF64($l16 + 32, $l7);
goto B18;
B23:
namespace\f48(192351921, 16);
namespace\__trap();
B22:
$l15 = ((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l4 : $l5;
$l16 = ((((((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B72; }
$l5 = $l15;
goto B69;
B72:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B20; }
$l17 = (namespace\__loadI32($l16));
$l16 = ($l16 + 4294967292) & 0xFFFFFFFF;
if ((($l17 === 32))) { continue 1; }
break;
}
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
B69:
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B18; }
B21:
if ((($l7 <= (0.0)))) { goto B19; }
if (((($l10 & 1) === 0))) { goto B19; }
$l18 = (namespace\__loadF64($l8 + 2824));
$t16 = namespace\__loadI328U($l8 + 3102);
$l19 = ((int)(($l18 == (0.0)))) & ((int)(($t16 !== 1)));
$l20 = $l11 ^ 1;
$l21 = -1.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B18; }
$l22 = $l9 & 1;
if (($l22)) { goto B107; }
$l15 = ((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l3;
$l16 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l4))) { goto B18; }
if ((($l15 === $l4))) { goto B117; }
if ((((namespace\__loadI32($l16)) !== 32))) { goto B107; }
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
B117:
break;
}
namespace\f48(192351921, 128);
namespace\__trap();
B107:
$l23 = $l4;
$l24 = 0.0;
$l25 = 0.0;
if (((($l12 & 1) === 0))) { goto B135; }
$l25 = (namespace\__loadF64($l8 + 2840));
B135:
$l26 = (($l7 > $l25)) ? ($l7 - $l25) : $l7;
$l27 = (\floor((($l26 * (85.33333333333333)) + (1.0E-6)))) + (1.0);
$l17 = 0;
$l11 = 0;
$l4 = $l23;
$l15 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l28 = (int)(($l11 === 45));
$l10 = $l17;
$l29 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = ((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l3;
$l15 = ((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l5;
$l17 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = 0;
if ((($l15 === $l4))) { goto B158; }
if ((($l14 === $l4))) { goto B157; }
$l16 = (namespace\__loadI32($l17));
if ((($l16 === 8203))) { goto B172; }
if ((($l16 !== 173))) { goto B171; }
if (((namespace\__loadI328U($l8 + 3064)))) { goto B179; }
if ((($l11 === 0))) { goto B179; }
if ((($l11 === 32))) { goto B179; }
if (($l28)) { goto B179; }
$l15 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B179; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B156; }
$l16 = (namespace\__loadI32((($l2 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l16 === 32))) { goto B179; }
if ((($l16 === 173))) { goto B179; }
if ((($l16 === 8288))) { goto B179; }
if (((((int)(($l21 < (0.0)))) === 0))) { goto B202; }
$t42 = namespace\__loadI328U($l8 + 3103);
$t43 = F1305::run($l0, $l1, 45, $l6, $l19, $t42);
$l21 = $l18 + $t43;
B202:
$l16 = ((int)(((\ceil(((($l24 + $l21) * (85.33333333333333)) + (-1.0E-6)))) <= $l27))) | ((int)(($l29 === $l23)));
$l29 = ($l16) ? $l15 : $l29;
$l10 = $l16 | $l10;
B179:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 2;
B172:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { continue 2; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B155; }
$l16 = (int)(((namespace\__loadI32((($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 8288));
$l29 = ($l16) ? $l29 : $l4;
$l10 = $l16 & $l10;
continue 2;
B171:
if (((((F82::run($l16)) & 1) === 0))) { goto B227; }
$l17 = ($l17 + 4) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
B227:
break;
}
break;
}
$l17 = (namespace\__loadI328U($l8 + 3103));
$t50 = F1305::run($l0, $l1, $l16, $l6, $l19, $l17);
$l25 = $l18 + $t50;
if ((($l16 !== 32))) { goto B243; }
$t52 = namespace\__loadF64($l8 + 2832);
$l25 = $l25 + $t52;
B243:
if ((($l11 === 0))) { goto B249; }
$t54 = F95::run($l0, $l1, $l11, $l16, $l6, $l19, $l17);
$l25 = $l25 + $t54;
B249:
$l24 = $l24 + $l25;
if ((($l11 === 0))) { goto B257; }
if ((((\ceil((($l24 * (85.33333333333333)) + (-1.0E-6)))) <= $l27))) { goto B257; }
if (($l22)) { goto B256; }
if ((($l16 !== 32))) { goto B256; }
$l15 = $l4;
goto B158;
B257:
$l11 = 32;
$l17 = 0;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l15 = $l4;
if ((($l16 === 32))) { continue 1; }
$l17 = $l10;
$l11 = $l16;
$l15 = $l29;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { continue 1; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B154; }
$l17 = $l10;
$l11 = $l16;
$l15 = $l29;
$l12 = (namespace\__loadI32((($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l12 === 8288))) { continue 1; }
$l17 = $l10;
$l11 = $l16;
$l15 = $l29;
if (((F80::run($l12)) & 1)) { continue 1; }
$l28 = ($l16 + 4294959088) & 0xFFFFFFFF;
if ((($l28 > 4))) { goto B152; }
$l17 = 0;
$l11 = $l16;
$l15 = $l4;
if ((((1 << ($l28 & 31)) & 0xFFFFFFFF) & 25)) { continue 1; }
goto B152;
B256:
$l16 = ((namespace\__loadI328U($l8 + 3062)) ^ 4294967295) & ((int)((($l23 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))));
$l15 = ($l16) ? $l29 : $l4;
$l12 = $l16 & $l10;
B158:
$l4 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l4 = ((($l4 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : $l4;
$l16 = (int)(!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
if (($l22)) { goto B313; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B313; }
$l16 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l15 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B322; }
$l16 = 1;
$l12 = 0;
$l4 = $l5;
goto B313;
B322:
if ((!(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B153; }
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l17 = (namespace\__loadI32($l16));
$l16 = ($l16 + 4) & 0xFFFFFFFF;
if ((($l17 === 32))) { continue 1; }
break;
}
$l16 = 0;
B313:
F1599::run($l0, $l1, $l2, $l3, $l23, $l4, $l6, $l26, $l8, $l16, $l16 & $l20, $l9, $l12, $l13);
$l12 = 0;
continue 2;
B157:
namespace\f48(192351921, 185);
namespace\__trap();
B156:
namespace\f48(192351921, 220);
namespace\__trap();
B155:
namespace\f48(192351921, 300);
namespace\__trap();
B154:
namespace\f48(192351921, 446);
namespace\__trap();
B153:
namespace\f48(192351921, 537);
namespace\__trap();
B152:
$l17 = 0;
$l11 = $l16;
$l15 = $l4;
$t75 = ($l16 + 4294967251) & 0xFFFFFFFF;
if ($t75 === 0) { continue 1; } elseif ($t75 === 1) { goto B364; } elseif ($t75 === 2) { continue 1; } else { goto B364; }
B364:
$l17 = $l10;
$l11 = $l16;
$l15 = $l29;
if (((namespace\__loadI328U($l8 + 3063)))) { continue 1; }
if (((F159::run($l16)) & 1)) { goto B374; }
if (((F159::run($l12)) & 1)) { goto B374; }
$l17 = $l10;
$l11 = $l16;
$l15 = $l29;
if ((($l12 < 3648))) { continue 1; }
$l17 = $l10;
$l11 = $l16;
$l15 = $l29;
if ((($l16 === 3660))) { continue 1; }
$l17 = $l10;
$l11 = $l16;
$l15 = $l29;
if ((($l12 > 3652))) { continue 1; }
B374:
$l17 = $l10;
$l11 = $l16;
$l15 = $l29;
if (((F160::run($l16)) & 1)) { continue 1; }
$l17 = (F162::run($l12));
$l15 = ($l17 & 1) ? $l29 : $l4;
$l17 = $l17 & $l10;
$l11 = $l16;
continue 1;
}
break;
}
B20:
namespace\f48(192351921, 36);
namespace\__trap();
B19:
F1599::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l11, $l11 ^ 1, $l9, 0, $l13);
return;
B18:
}
}
