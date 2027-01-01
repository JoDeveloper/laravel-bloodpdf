<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1482 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l6 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$l8 = $l3 & 255;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = ($l1 + (((($l7 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l15 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l15))) { goto B33; }
$l16 = (namespace\__loadI328U((($l14 + 55) & 0xFFFFFFFF)));
$l17 = (namespace\__loadI328U((($l14 + 51) & 0xFFFFFFFF)));
$l18 = (namespace\__loadI328U((($l14 + 50) & 0xFFFFFFFF)));
$l19 = (namespace\__loadF64((($l14 + 40) & 0xFFFFFFFF)));
$l20 = (namespace\__loadF64($l14));
$l21 = 0.0;
$t7 = ((namespace\__loadI328U((($l14 + 48) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t7 === 0) { goto B51; } elseif ($t7 === 1) { goto B50; } elseif ($t7 === 2) { goto B52; } elseif ($t7 === 3) { goto B28; } elseif ($t7 === 4) { goto B49; } elseif ($t7 === 5) { goto B28; } elseif ($t7 === 6) { goto B28; } elseif ($t7 === 7) { goto B48; } else { goto B28; }
B52:
if (($l8)) { goto B30; }
$l21 = 0.0;
if (((((int)(($l20 >= (0.0)))) === 0))) { goto B28; }
$l21 = $l20;
if ((($l20 == (0.0)))) { goto B29; }
goto B28;
B51:
$l21 = (F619::run($l20));
goto B28;
B50:
$l21 = 0.0;
if ((($l8 === 0))) { goto B28; }
$l21 = (namespace\__fdiv($l20, (100.0))) * $l4;
goto B28;
B49:
$l22 = (namespace\__loadI328U((($l14 + 54) & 0xFFFFFFFF)));
$l21 = (namespace\__loadF64((($l14 + 24) & 0xFFFFFFFF)));
$l20 = (namespace\__loadF64((($l14 + 8) & 0xFFFFFFFF)));
$t16 = namespace\__loadF64((($l14 + 16) & 0xFFFFFFFF));
$t17 = namespace\__loadF64((($l14 + 32) & 0xFFFFFFFF));
F1508::run(($l6 + 16) & 0xFFFFFFFF, $l16, $t16, $t17, $l3, $l4);
if ((((namespace\__loadI64($l6 + 16)) !== 1))) { goto B47; }
$t20 = namespace\__loadI64($l6 + 24);
$l21 = \unpack('e', \pack('q', $t20))[1];
goto B28;
B48:
if (((($l16 & 255) !== 3))) { goto B31; }
if ((($l8 === 0))) { goto B32; }
$l21 = 0.0;
$l20 = $l20 + ((namespace\__fdiv($l19, (100.0))) * $l4);
if (((((int)(($l20 >= (0.0)))) === 0))) { goto B28; }
$l21 = $l20;
if ((($l20 == (0.0)))) { goto B29; }
goto B28;
B47:
F1508::run($l6, $l22, $l20, $l21, $l3, $l4);
$t25 = namespace\__loadF64($l6 + 8);
$l21 = (((namespace\__loadI64($l6)) === 1)) ? $t25 : (0.0);
goto B28;
B33:
$l23 = 1;
if ((($l9 === 0))) { goto B113; }
$l23 = 1;
if (((($l3 & 255) === 0))) { goto B113; }
$l20 = 0.0;
$l21 = $l5 + (($l4 - $l12) - ($l5 * (namespace\__u64tof((namespace\__sub64(((\is_int($v64 = $l2 + $l11) ? $v64 : namespace\__add64($l2, $l11))), $l7))))));
if (((((int)(($l21 >= (0.0)))) === 0))) { goto B120; }
$l20 = $l21;
if ((($l21 != (0.0)))) { goto B120; }
$l20 = 0.0;
B120:
$l12 = 1.0;
$l21 = $l10 + ($l5 * (namespace\__u64tof($l9)));
if ((($l21 < (1.0)))) { goto B130; }
if ((($l21 != $l21))) { goto B130; }
$l12 = $l21;
if ((($l21 != (1.0)))) { goto B130; }
$l12 = 1.0;
B130:
$l15 = namespace\__sat_u64((namespace\__fdiv(($l20 + (0.001)), $l12)));
$l15 = (((1 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : 1;
$l23 = ((($l15 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN))) ? $l15 : 64;
B113:
$l9 = 0;
namespace\__zero24($l6 + 120);
namespace\__storeI64($l6 + 96, 0);
namespace\__storeI64($l6 + 104, 0);
namespace\__storeI64($l6 + 112, 0);
$l8 = ($l1 + 51) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = ((($l2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l2;
$l18 = ((($l9 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF;
$l14 = ($l8 + $l18) & 0xFFFFFFFF;
$l17 = ($l1 + $l18) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l9))) { goto B164; }
$l18 = (namespace\__loadI328U((($l17 + 51) & 0xFFFFFFFF)));
if (((namespace\__loadI328U((($l17 + 50) & 0xFFFFFFFF))) & 1)) { goto B170; }
if (((($l18 & 1) === 0))) { goto B169; }
B170:
$l16 = $l18 | $l16;
$l7 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 !== $l7))) { goto B181; }
$l7 = $l2;
goto B160;
B181:
if (((namespace\__loadI328U((($l14 + 4294967295) & 0xFFFFFFFF))))) { goto B187; }
if ((((namespace\__loadI328U($l14)) !== 1))) { goto B160; }
B187:
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
B169:
$t44 = namespace\__loadI64($l6 + 128);
if ((!((255 ^ \PHP_INT_MIN) < ($t44 ^ \PHP_INT_MIN)))) { goto B163; }
B164:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l6 + 136)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l6 + 128)));
namespace\__storeI64($l0, (namespace\__loadI64($l6 + 120)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l6 + 96)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l6 + 104)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l6 + 112)));
namespace\__storeI328($l0 + 48, $l16 & 1);
$__bloodpdfEngineG0 = ($l6 + 144) & 0xFFFFFFFF;
return;
B163:
F1872::run(($l6 + 120) & 0xFFFFFFFF, $l17);
F962::run(($l6 + 96) & 0xFFFFFFFF, 0);
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l17 = ($l17 + 64) & 0xFFFFFFFF;
continue 1;
}
B160:
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l23))) { goto B229; }
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l13 = (namespace\__loadI64($l6 + 128));
if ((((255 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B229; }
$l14 = $l17;
$l15 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l15 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { continue 2; }
if ((((255 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { continue 2; }
namespace\__copy($__bloodpdfEngineM, ($l6 + 32) & 0xFFFFFFFF, $l14, 64);
namespace\__storeI3216($l6 + 82, 0);
F1872::run(($l6 + 120) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF);
F962::run(($l6 + 96) & 0xFFFFFFFF, $l18);
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l13 = (namespace\__loadI64($l6 + 128));
continue 1;
}
break;
}
B229:
$l9 = $l7;
continue 1;
}
B32:
$l21 = 0.0;
if (((((int)(($l20 >= (0.0)))) === 0))) { goto B28; }
$l21 = $l20;
if ((($l20 != (0.0)))) { goto B28; }
goto B29;
B31:
$l16 = (namespace\__loadI328U((($l14 + 56) & 0xFFFFFFFF))) & 1;
$l21 = ($l16) ? (0.0) : $l20;
if ((($l16 === 0))) { goto B28; }
if ((($l8 === 0))) { goto B28; }
$l21 = (namespace\__fdiv($l20, (100.0))) * $l4;
goto B28;
B30:
$l21 = 0.0;
$l20 = $l20 + ((namespace\__fdiv($l19, (100.0))) * $l4);
if (((((int)(($l20 >= (0.0)))) === 0))) { goto B28; }
$l21 = $l20;
if ((($l20 != (0.0)))) { goto B28; }
B29:
$l21 = 0.0;
B28:
if (($l18 & 1)) { goto B293; }
if (((($l17 & 1) === 0))) { goto B292; }
B293:
$l7 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l10 = $l10 + $l21;
$l11 = $l13;
continue 2;
B292:
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l12 = $l12 + $l21;
continue 1;
}
break;
}
}
}
