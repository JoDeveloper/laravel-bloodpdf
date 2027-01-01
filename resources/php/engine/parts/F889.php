<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F889 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 16) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 32));
namespace\__storeI64($l2 + 56, $l3);
$l4 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 48, $l4);
namespace\__storeI32($l2 + 44, (namespace\__loadI32($l2 + 20)));
$l1 = (namespace\__loadI32($l2 + 16));
namespace\__storeI32($l2 + 40, $l1);
$l5 = (int)(($l3 < -6917529027641081856));
$l6 = ($l5) ? (($l2 + 40) & 0xFFFFFFFF) : $l1;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = ($l5) ? (((($l3 >> 56) & 255)) & 31) : $l4;
if ((($l11 === 0))) { goto B40; }
$l1 = (namespace\__loadI328U($l6));
if ((($l1 !== 45))) { goto B44; }
$l10 = 1;
$l9 = 1;
goto B40;
B44:
$l10 = ((int)((($l1 & 255) === 43)));
$l9 = 0;
B40:
$l12 = ((($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l10;
$l1 = ($l6 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l10))) { goto B75; }
$l5 = (namespace\__loadI328U($l1));
$l14 = ($l5 + 4294967248) & 0xFFFFFFFF;
if (((($l14 & 255) < 10))) { goto B81; }
$l14 = $l8 | ((int)(($l5 !== 46)));
$l8 = 1;
if (((($l14 & 1) === 0))) { goto B80; }
if (((($l13 & 1) === 0))) { goto B74; }
if (((($l5 | 32) === 101))) { goto B72; }
if ((($l3 < 1))) { goto B64; }
namespace\f64(($l2 + 40) & 0xFFFFFFFF);
goto B64;
B81:
if ((((99999999999999999 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B100; }
$l4 = namespace\__add64(((\is_int($v64 = $l4 * 10) ? $v64 : namespace\__mul64($l4, 10))), ($l14 & 255));
$l13 = 1;
$l5 = $l8 & 1;
$l8 = 0;
if ((($l5 === 0))) { goto B80; }
$l15 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
if ((($l15 >= $l7))) { goto B71; }
$l8 = 1;
$l13 = 1;
$l7 = $l15;
goto B80;
B100:
$l13 = 1;
if (((($l8 & 1) === 0))) { goto B118; }
$l8 = 1;
goto B80;
B118:
$l15 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
if ((($l15 < $l7))) { goto B70; }
$l8 = 0;
$l7 = $l15;
B80:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
B75:
if (($l13 & 1)) { goto B73; }
B74:
$l12 = 0;
$l16 = 0;
if ((($l3 < 1))) { goto B60; }
namespace\f64(($l2 + 40) & 0xFFFFFFFF);
$l16 = 0;
$l12 = 0;
goto B60;
B73:
if ((($l3 < 1))) { goto B63; }
namespace\f64(($l2 + 40) & 0xFFFFFFFF);
goto B63;
B72:
$l5 = 0;
$l17 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B153; }
$l5 = 1;
$l1 = (namespace\__loadI328U((($l1 + 1) & 0xFFFFFFFF)));
if ((($l1 !== 45))) { goto B158; }
$l17 = (\is_int($v64 = $l10 + 2) ? $v64 : namespace\__add64($l10, 2));
goto B153;
B158:
$l17 = ((($l1 & 255) === 43)) ? ((\is_int($v64 = $l10 + 2) ? $v64 : namespace\__add64($l10, 2))) : $l17;
$l5 = 0;
B153:
$l10 = ((($l17 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l17;
$l1 = ($l6 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = 0;
$l12 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l12))) { goto B173; }
$l8 = (namespace\__loadI328U($l1));
if ((($l8 <= 47))) { goto B69; }
if ((($l8 >= 58))) { goto B68; }
if ((($l15 >= 10000))) { goto B184; }
namespace\f20($l2, $l15, $l15 >> (63 & 63), 10, 0);
$t30 = namespace\__loadI64($l2 + 8);
$l15 = (namespace\__loadI64($l2));
if ((($t30 !== ($l15 >> (63 & 63))))) { goto B67; }
$l15 = namespace\__add64($l15, (((($l8 + 4294967248) & 0xFFFFFFFF)) & 255));
B184:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
continue 1;
}
B173:
if ((($l3 < 1))) { goto B65; }
goto B66;
B71:
namespace\f45(518866817, 85);
namespace\__trap();
B70:
namespace\f45(518866817, 94);
namespace\__trap();
B69:
$l10 = $l12;
if ((($l3 >= 1))) { goto B66; }
goto B65;
B68:
$l10 = $l12;
if ((($l3 >= 1))) { goto B66; }
goto B65;
B67:
namespace\f45(518866817, 205);
namespace\__trap();
B66:
namespace\f64(($l2 + 40) & 0xFFFFFFFF);
B65:
$l12 = 0;
$l16 = 0;
if ((($l10 === $l17))) { goto B60; }
$l12 = ($l5) ? ((\is_int($v64 = 0 - $l15) ? $v64 : namespace\__sub64(0, $l15))) : $l15;
$t37 = (int)(($l12 < 0));
$l12 = (\is_int($v64 = $l7 + $l12) ? $v64 : namespace\__add64($l7, $l12));
if ((($t37 !== ((int)(($l12 < $l7)))))) { goto B62; }
$l7 = $l12;
B64:
$l12 = 0;
$l16 = 0;
if (((($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B60; }
B63:
$l18 = namespace\__u64tof($l4);
if ((($l4 === 0))) { goto B242; }
if ((($l7 === 0))) { goto B242; }
$l10 = $l7;
if ((($l7 > -1))) { goto B248; }
if ((($l7 === (PHP_INT_MIN)))) { goto B61; }
$l10 = (\is_int($v64 = 0 - $l7) ? $v64 : namespace\__sub64(0, $l7));
B248:
$l10 = ((($l10 ^ \PHP_INT_MIN) < (400 ^ \PHP_INT_MIN))) ? $l10 : 400;
$l19 = 1.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B257; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l19 = $l19 * (10.0);
continue 1;
}
B257:
if ((($l7 > -1))) { goto B268; }
$l18 = namespace\__fdiv($l18, $l19);
goto B267;
B268:
$l18 = $l19 * $l18;
B267:
$l12 = 0;
$l16 = 0;
if ((((\abs($l18)) == (INF)))) { goto B60; }
B242:
$l16 = \unpack('q', \pack('e', (($l9) ? (-$l18) : $l18)))[1];
$l12 = 1;
goto B60;
B62:
namespace\f45(518866817, 232);
namespace\__trap();
B61:
namespace\f45(518866817, 269);
namespace\__trap();
B60:
namespace\__storeI64($l0, $l12);
namespace\__storeI64($l0 + 8, $l16);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
}
}
