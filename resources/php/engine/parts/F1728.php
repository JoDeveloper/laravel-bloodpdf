<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1728 {
public static function run($l0, $l1, $l2) {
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
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = ((\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1))) & 63;
$l4 = namespace\__sub64(((((56 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? 120 : 56), $l4);
namespace\f97(($l3 + 72) & 0xFFFFFFFF, namespace\__add64(((\is_int($v64 = $l2 + $l4) ? $v64 : namespace\__add64($l2, $l4))), 9));
namespace\f213(($l3 + 72) & 0xFFFFFFFF, $l1, $l2);
$l1 = 128;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\f99(($l3 + 72) & 0xFFFFFFFF, $l1);
if ((($l4 === 0))) { goto B28; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l1 = 0;
continue 1;
}
B28:
$l2 = $l2 << (3 & 63);
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 64))) { goto B41; }
namespace\f99(($l3 + 72) & 0xFFFFFFFF, ((namespace\__shru64($l2, $l4)) & 0xFFFFFFFF));
$l4 = (\is_int($v64 = $l4 + 8) ? $v64 : namespace\__add64($l4, 8));
continue 1;
}
B41:
$l5 = (namespace\__loadI32($l3 + 72));
$l6 = (namespace\__loadI64($l3 + 80));
namespace\__fill($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, 0, 64);
$l7 = (($l6 === 0)) ? 1299392 : $l5;
$l8 = (\is_int($v64 = $l6 + 2) ? $v64 : namespace\__add64($l6, 2));
$l9 = (\is_int($v64 = $l6 + 3) ? $v64 : namespace\__add64($l6, 3));
$l10 = 1732584193;
$l11 = 4023233417;
$l12 = 2562383102;
$l13 = 271733878;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B64; }
$l2 = (($l9 >> 2) & 4611686018427387903);
$l15 = (($l8 >> 2) & 4611686018427387903);
$l1 = 0;
$l4 = -64;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 !== 0))) { goto B78; }
$l16 = 0;
$l4 = 0;
$l15 = 5;
$l2 = 1;
$l17 = 0;
$l18 = $l10;
$l19 = $l11;
$l1 = $l12;
$l20 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = $l20;
$l20 = $l1;
$l1 = $l19;
if ((($l4 === 64))) { goto B90; }
if ((((15 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B99; }
$l19 = (($l20 ^ $l21) & $l1) ^ $l21;
$l22 = $l4;
goto B98;
B99:
if ((((31 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B106; }
$l22 = $l2 & 15;
$l19 = (($l1 ^ $l20) & $l21) ^ $l20;
goto B98;
B106:
if ((((47 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B113; }
$l22 = $l15 & 15;
$l19 = ($l20 ^ $l1) ^ $l21;
goto B98;
B113:
$l22 = $l17 & 15;
$l19 = ($l1 | ($l21 ^ 4294967295)) ^ $l20;
B98:
$t10 = namespace\__loadI32((($l16 + 1224096) & 0xFFFFFFFF));
$t11 = namespace\__loadI32((((($l3 + 8) & 0xFFFFFFFF) + (((($l22 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t12 = namespace\__loadI32((($l16 + 1224352) & 0xFFFFFFFF));
$l19 = ((namespace\__rotl32((((((($l19 + $l18) & 0xFFFFFFFF) + $t10) & 0xFFFFFFFF) + $t11) & 0xFFFFFFFF), $t12)) + $l1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l2 = (\is_int($v64 = $l2 + 5) ? $v64 : namespace\__add64($l2, 5));
$l15 = (\is_int($v64 = $l15 + 3) ? $v64 : namespace\__add64($l15, 3));
$l17 = (\is_int($v64 = $l17 + 7) ? $v64 : namespace\__add64($l17, 7));
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$l18 = $l21;
continue 1;
}
B90:
$l7 = ($l7 + 64) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + -64) ? $v64 : namespace\__add64($l8, -64));
$l9 = (\is_int($v64 = $l9 + -64) ? $v64 : namespace\__add64($l9, -64));
$l14 = (\is_int($v64 = $l14 + 64) ? $v64 : namespace\__add64($l14, 64));
$l13 = ($l21 + $l13) & 0xFFFFFFFF;
$l12 = ($l20 + $l12) & 0xFFFFFFFF;
$l11 = ($l1 + $l11) & 0xFFFFFFFF;
$l10 = ($l18 + $l10) & 0xFFFFFFFF;
continue 2;
B78:
if ((($l2 === 0))) { goto B146; }
if ((($l15 === 0))) { goto B67; }
$l17 = (\is_int($v64 = $l14 + $l4) ? $v64 : namespace\__add64($l14, $l4));
if ((!namespace\__ltu64(((\is_int($v64 = $l17 + 66) ? $v64 : namespace\__add64($l17, 66))), $l6))) { goto B66; }
if ((!namespace\__ltu64(((\is_int($v64 = $l17 + 67) ? $v64 : namespace\__add64($l17, 67))), $l6))) { goto B65; }
$t17 = namespace\__loadI32((($l7 + $l1) & 0xFFFFFFFF));
namespace\__storeI32((((($l3 + 8) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF), $t17);
$l4 = (\is_int($v64 = $l4 + 4) ? $v64 : namespace\__add64($l4, 4));
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
B146:
break;
}
break;
}
namespace\f48(724064141, 4);
namespace\__trap();
B67:
namespace\f48(724064141, 9);
namespace\__trap();
B66:
namespace\f48(724064141, 17);
namespace\__trap();
B65:
namespace\f48(724064141, 25);
namespace\__trap();
B64:
if ((((namespace\__loadI64($l3 + 88)) === 0))) { goto B180; }
namespace\f85($l5);
B180:
namespace\__storeI64($l0 + 8, (((($l13 << (32 & 63)) | (($l12 & 4278190080))) | (($l12 & 16711680))) | (($l12 & 65280))) | (($l12 & 255)));
namespace\__storeI64($l0, (((($l11 << (32 & 63)) | (($l10 & 4278190080))) | (($l10 & 16711680))) | (($l10 & 65280))) | (($l10 & 255)));
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
}
}
