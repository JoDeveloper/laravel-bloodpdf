<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2546 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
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
if (($addr = $l0 + 816) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== 4294967295))) { goto B22; }
if (($addr = $l0 + 824) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\unpack('V', $__bloodpdfEngineM, $addr)[1]))) { goto B22; }
if (($addr = $l0 + 854) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 1)) { goto B22; }
if (($addr = $l0 + 855) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 1)) { goto B22; }
if (($addr = $l0 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (((($l1 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B22; }
if (($addr = $l0 + 600) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\unpack('V', $__bloodpdfEngineM, $addr)[1]))) { goto B22; }
if (($addr = $l0 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B22; }
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l4 = ($l1 & 0xFFFFFFFF);
$l5 = ($l3 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32((($l5 + 4294967292) & 0xFFFFFFFF)));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B21; }
if (($addr = $l0 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l9 = (namespace\__loadI3216U((((($l8 + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B20; }
$l5 = (namespace\__loadI32((($l5 + 4294967288) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B19; }
$l10 = (namespace\__loadI3216U((((($l8 + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B18; }
if (($addr = $l0 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l5 = ($l11 + ((($l9 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = (int)(($l12 < -6917529027641081856));
if ((((($l13) ? (((($l12 >> 56) & 255)) & 31) : $t28) !== 5))) { goto B22; }
$l9 = ($l11 + ((($l10 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (((namespace\f21(($l13) ? $l5 : $t33, 1050011, 5)))) { goto B22; }
$l5 = (int)(($l12 < -6917529027641081856));
if ((((($l5) ? (((($l12 >> 56) & 255)) & 31) : $l14) !== 5))) { goto B22; }
if (((namespace\f21(($l5) ? $l9 : $l10, 1059049, 5)))) { goto B22; }
$l1 = (\is_int($v64 = $l1 + -3) ? $v64 : namespace\__add64($l1, -3));
$l9 = ((((($l4 << (2 & 31)) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B17; }
$l5 = (namespace\__loadI3216U((((($l8 + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B16; }
$l5 = ($l11 + ((($l5 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l13 = (int)(($l12 < -6917529027641081856));
$l10 = ($l13) ? $l5 : $t43;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = ($l13) ? (((($l12 >> 56) & 255)) & 31) : $t45;
if ((($l12 !== 4))) { goto B138; }
if ((((namespace\__loadI32($l10)) === 2036625250))) { goto B136; }
$l5 = (namespace\__loadI32($l10));
$l5 = ((int)(($l5 === 1836216166))) | ((int)(($l5 === 1852399981)));
goto B137;
B138:
$t50 = ((($l12 & 0xFFFFFFFF)) + 4294967293) & 0xFFFFFFFF;
if ($t50 === 0) { goto B158; } elseif ($t50 === 1) { goto B22; } elseif ($t50 === 2) { goto B156; } elseif ($t50 === 3) { goto B155; } elseif ($t50 === 4) { goto B157; } elseif ($t50 === 5) { goto B154; } elseif ($t50 === 6) { goto B22; } elseif ($t50 === 7) { goto B153; } else { goto B22; }
B158:
$t51 = namespace\__loadI6416U($l10);
$t52 = namespace\__loadI648U((($l10 + 2) & 0xFFFFFFFF));
$l12 = $t51 | ($t52 << (16 & 63));
$l5 = ((int)(($l12 === 7758190))) | ((int)(($l12 === 7760228)));
goto B137;
B157:
$l5 = 1;
$t53 = namespace\__loadI6432U((($l10 + 3) & 0xFFFFFFFF));
$t54 = namespace\__loadI6432U($l10);
$l12 = ($t53 << (32 & 63)) | $t54;
if ((($l12 === 7308325599707427425))) { goto B137; }
if ((($l12 === 7957695015476749683))) { goto B137; }
if ((($l12 === 8317138478814225764))) { goto B137; }
goto B22;
B156:
$l5 = 1;
$t58 = namespace\__loadI6432U((($l10 + 1) & 0xFFFFFFFF));
$t59 = namespace\__loadI6432U($l10);
if ((((($t58 << (32 & 63)) | $t59) === 7306080439828575073))) { goto B137; }
goto B22;
B155:
$l5 = 1;
$t61 = namespace\__loadI6432U((($l10 + 2) & 0xFFFFFFFF));
$t62 = namespace\__loadI6432U($l10);
$l12 = ($t61 << (32 & 63)) | $t62;
if ((($l12 === 7310034232387529062))) { goto B137; }
if ((($l12 === 7453295074007411044))) { goto B137; }
if ((($l12 === 8243105062430270824))) { goto B137; }
if ((($l12 === 8243122710720177507))) { goto B137; }
if ((($l12 === 8243122715015212902))) { goto B137; }
goto B22;
B154:
if ((((namespace\__loadI64($l10)) === 8387236756199926118))) { goto B152; }
goto B22;
B153:
if (((namespace\f21($l10, 1057946, 10)))) { goto B22; }
B152:
$l5 = 1;
B137:
if ((($l1 === 0))) { goto B22; }
$l9 = ($l9 + 4294967292) & 0xFFFFFFFF;
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
if (($l5)) { continue 1; }
goto B22;
B136:
break;
}
namespace\__storeI32($l0 + 816, $l6);
namespace\__storeI64($l0 + 820, 0);
namespace\__storeI32($l0 + 672, $l6);
namespace\__storeI64($l0 + 648, $l2);
namespace\__storeI64($l0 + 664, (namespace\__loadI64($l0 + 376)));
namespace\__storeI64($l0 + 656, (namespace\__loadI64($l0 + 352)));
if ((((namespace\__loadI64($l0 + 792)) === 0))) { goto B232; }
namespace\__storeI64($l0 + 792, 0);
B232:
namespace\__storeI328($l0 + 853, 0);
namespace\__storeI64($l0 + 828, 0);
B22:
return;
B21:
namespace\f48(1908653725, 41);
namespace\__trap();
B20:
namespace\f48(1908653725, 37);
namespace\__trap();
B19:
namespace\f48(1908653725, 52);
namespace\__trap();
B18:
namespace\f48(1908653725, 48);
namespace\__trap();
B17:
namespace\f48(1908653725, 88);
namespace\__trap();
B16:
namespace\f48(1908653725, 84);
namespace\__trap();
}
}
