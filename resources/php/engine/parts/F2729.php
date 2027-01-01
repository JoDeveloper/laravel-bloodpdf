<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2729 {
public static function run($l0, $l1, $l2) {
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
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = $l2 & 255;
if (((($l1 ^ \PHP_INT_MIN) < (10000000000000000 ^ \PHP_INT_MIN)))) { goto B14; }
$l5 = namespace\__add64((namespace\__add64((((int)(namespace\__ltu64($l1, -8446744073709551616)))), (((int)(namespace\__ltu64($l1, 1000000000000000000)))))), (((int)((($l1 ^ \PHP_INT_MIN) < (100000000000000000 ^ \PHP_INT_MIN))))));
$l6 = (\is_int($v64 = 20 - $l5) ? $v64 : namespace\__sub64(20, $l5));
$l7 = ($l5 & 0xFFFFFFFF);
$l8 = ((namespace\__divu64($l1, 10000000000000000)) & 0xFFFFFFFF);
goto B13;
B14:
$l8 = 0;
$l6 = (F2622::run($l1));
$l7 = 0;
B13:
F2730::run(($l3 + 24) & 0xFFFFFFFF, $l0, (\is_int($v64 = $l6 + $l4) ? $v64 : namespace\__add64($l6, $l4)));
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l10 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B32; }
namespace\__storeI64($l0 + 8, $l10);
$l5 = $l10;
B32:
if (((($l2 & 255) === 0))) { goto B53; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B52; }
$l2 = (namespace\__loadI32($l0));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B60; }
namespace\__store24($l3 + 56, 0, $l5, $l2);
F1958::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$l2 = (namespace\__loadI32($l3 + 56));
$l5 = (namespace\__loadI64($l3 + 64));
namespace\__store24($l0, (namespace\__loadI64($l3 + 72)), $l5, $l2);
B60:
namespace\__storeI328((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), 45);
B53:
$l9 = (\is_int($v64 = $l9 + $l4) ? $v64 : namespace\__add64($l9, $l4));
if ((((99999999 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B82; }
F2634::run(($l3 + 40) & 0xFFFFFFFF, ($l1 & 0xFFFFFFFF), $l6);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((($l6 !== 8))) { goto B89; }
if (((($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B51; }
if ((namespace\__ltu64(((\is_int($v64 = $l5 + -8) ? $v64 : namespace\__add64($l5, -8))), $l9))) { goto B51; }
$l2 = (namespace\__loadI32($l0));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B98; }
namespace\__store24($l3 + 56, 0, $l5, $l2);
F1958::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$l2 = (namespace\__loadI32($l3 + 56));
$l5 = (namespace\__loadI64($l3 + 64));
namespace\__store24($l0, (namespace\__loadI64($l3 + 72)), $l5, $l2);
B98:
namespace\__storeI64((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
goto B45;
B89:
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((((3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B47; }
if (((($l5 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B125; }
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + -2) ? $v64 : namespace\__add64($l5, -2))), $l9))) { goto B46; }
B125:
namespace\f48(1626211662, 85);
namespace\__trap();
B82:
if (((($l1 ^ \PHP_INT_MIN) < (10000000000000000 ^ \PHP_INT_MIN)))) { goto B48; }
namespace\__storeI32($l3 + 56, (F2681::run($l8)));
$l6 = namespace\__divu64($l1, 100000000);
$l2 = ((namespace\__add64(((\is_int($v64 = $l8 * 4194967296) ? $v64 : namespace\__mul64($l8, 4194967296))), $l6)) & 0xFFFFFFFF);
$l8 = namespace\__divu($l2, 10000);
namespace\__storeI32($l3 + 60, (F2681::run($l8)));
namespace\__storeI32($l3 + 64, (F2681::run(((namespace\__mul32($l8, 4294957296)) + $l2) & 0xFFFFFFFF)));
$l2 = ((namespace\__add64(((\is_int($v64 = $l6 * 4194967296) ? $v64 : namespace\__mul64($l6, 4194967296))), $l1)) & 0xFFFFFFFF);
$l8 = namespace\__divu($l2, 10000);
namespace\__storeI32($l3 + 68, (F2681::run($l8)));
$l1 = (namespace\__loadI64((((($l3 + 56) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF)));
$l4 = (namespace\__loadI64($l3 + 64));
$l7 = (F2681::run(((namespace\__mul32($l8, 4294957296)) + $l2) & 0xFFFFFFFF));
if (((($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B156; }
$l6 = (\is_int($v64 = $l5 + -8) ? $v64 : namespace\__add64($l5, -8));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B155; }
B156:
namespace\f48(1626211662, 124);
namespace\__trap();
B155:
$l2 = (namespace\__loadI32($l0));
$l8 = 0;
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B169; }
namespace\__store24($l3 + 56, 0, $l5, $l2);
F1958::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$l2 = (namespace\__loadI32($l3 + 56));
$l5 = (namespace\__loadI64($l3 + 64));
$l11 = (namespace\__loadI64($l3 + 72));
namespace\__store24($l0, $l11, $l5, $l2);
$l6 = (\is_int($v64 = $l5 + -8) ? $v64 : namespace\__add64($l5, -8));
$l8 = (int)(($l11 === 0));
B169:
namespace\__storeI64((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
if (((($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B50; }
$l1 = (\is_int($v64 = $l10 + -12) ? $v64 : namespace\__add64($l10, -12));
if (((($l6 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B50; }
if ((($l8 === 0))) { goto B197; }
namespace\__store24($l3 + 56, 0, $l5, $l2);
F1958::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$l2 = (namespace\__loadI32($l3 + 56));
$l5 = (namespace\__loadI64($l3 + 64));
namespace\__store24($l0, (namespace\__loadI64($l3 + 72)), $l5, $l2);
B197:
namespace\__storeI64((($l2 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l4);
$l1 = (namespace\__loadI64($l0 + 8));
if (((($l1 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B49; }
$l5 = (\is_int($v64 = $l10 + -4) ? $v64 : namespace\__add64($l10, -4));
if ((namespace\__ltu64(((\is_int($v64 = $l1 + -4) ? $v64 : namespace\__add64($l1, -4))), $l5))) { goto B49; }
$l2 = (namespace\__loadI32($l0));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B225; }
namespace\__store24($l3 + 56, 0, $l1, $l2);
F1958::run(($l3 + 56) & 0xFFFFFFFF, $l1, $l1, 3252423325);
$l2 = (namespace\__loadI32($l3 + 56));
$l1 = (namespace\__loadI64($l3 + 64));
namespace\__store24($l0, (namespace\__loadI64($l3 + 72)), $l1, $l2);
B225:
namespace\__storeI32((($l2 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l7);
goto B45;
B52:
namespace\f48(1626211662, 42);
namespace\__trap();
B51:
namespace\f48(1626211662, 64);
namespace\__trap();
B50:
namespace\f48(1626211662, 128);
namespace\__trap();
B49:
namespace\f48(1626211662, 134);
namespace\__trap();
B48:
F2624::run(($l3 + 8) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l3 + 16));
$l1 = (namespace\__loadI64($l3 + 8));
if ((($l6 === 16))) { goto B264; }
$l6 = $l6 << (3 & 63);
$l1 = (namespace\__shru64($l1, ((\is_int($v64 = 0 - $l6) ? $v64 : namespace\__sub64(0, $l6))))) | ($l4 << ($l6 & 63));
B264:
if (((($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B271; }
$l6 = (\is_int($v64 = $l5 + -8) ? $v64 : namespace\__add64($l5, -8));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B270; }
B271:
namespace\f48(1626211662, 108);
namespace\__trap();
B270:
$l2 = (namespace\__loadI32($l0));
$l8 = 0;
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B284; }
namespace\__store24($l3 + 56, 0, $l5, $l2);
F1958::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$l2 = (namespace\__loadI32($l3 + 56));
$l5 = (namespace\__loadI64($l3 + 64));
$l11 = (namespace\__loadI64($l3 + 72));
namespace\__store24($l0, $l11, $l5, $l2);
$l6 = (\is_int($v64 = $l5 + -8) ? $v64 : namespace\__add64($l5, -8));
$l8 = (int)(($l11 === 0));
B284:
namespace\__storeI64((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
if (((($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B307; }
$l1 = (\is_int($v64 = $l10 + -8) ? $v64 : namespace\__add64($l10, -8));
if (((($l6 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B307; }
if ((($l8 === 0))) { goto B313; }
namespace\__store24($l3 + 56, 0, $l5, $l2);
F1958::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$l2 = (namespace\__loadI32($l3 + 56));
$l5 = (namespace\__loadI64($l3 + 64));
namespace\__store24($l0, (namespace\__loadI64($l3 + 72)), $l5, $l2);
B313:
namespace\__storeI64((($l2 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l4);
goto B45;
B307:
namespace\f48(1626211662, 112);
namespace\__trap();
B47:
if (((($l5 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B338; }
$l6 = (\is_int($v64 = $l5 + -4) ? $v64 : namespace\__add64($l5, -4));
if (((($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B338; }
$l12 = (namespace\__loadI32($l3 + 48));
$l8 = ($l1 & 0xFFFFFFFF);
$l7 = 0;
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B348; }
namespace\__store24($l3 + 56, 0, $l5, $l2);
F1958::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$l2 = (namespace\__loadI32($l3 + 56));
$l5 = (namespace\__loadI64($l3 + 64));
$l1 = (namespace\__loadI64($l3 + 72));
namespace\__store24($l0, $l1, $l5, $l2);
$l6 = (\is_int($v64 = $l5 + -4) ? $v64 : namespace\__add64($l5, -4));
$l7 = (int)(($l1 === 0));
B348:
namespace\__storeI32((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l8);
if (((($l5 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B337; }
$l1 = (\is_int($v64 = $l10 + -4) ? $v64 : namespace\__add64($l10, -4));
if (((($l6 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B337; }
if ((($l7 === 0))) { goto B376; }
namespace\__store24($l3 + 56, 0, $l5, $l2);
F1958::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$l2 = (namespace\__loadI32($l3 + 56));
$l5 = (namespace\__loadI64($l3 + 64));
namespace\__store24($l0, (namespace\__loadI64($l3 + 72)), $l5, $l2);
B376:
namespace\__storeI32((($l2 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l12);
goto B45;
B338:
namespace\f48(1626211662, 73);
namespace\__trap();
B337:
namespace\f48(1626211662, 78);
namespace\__trap();
B46:
$l8 = ($l1 & 0xFFFFFFFF);
$l7 = 0;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B405; }
namespace\__store24($l3 + 56, 0, $l5, $l2);
F1958::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$l2 = (namespace\__loadI32($l3 + 56));
$l5 = (namespace\__loadI64($l3 + 64));
$l6 = (namespace\__loadI64($l3 + 72));
namespace\__store24($l0, $l6, $l5, $l2);
$l7 = (int)(($l6 === 0));
B405:
namespace\__storeI3216((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l8);
$l6 = (\is_int($v64 = $l9 + 2) ? $v64 : namespace\__add64($l9, 2));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B44; }
$l8 = (((($l1 >> 16) & 281474976710655)) & 0xFFFFFFFF);
if ((($l7 === 0))) { goto B432; }
namespace\__store24($l3 + 56, 0, $l5, $l2);
F1958::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$l2 = (namespace\__loadI32($l3 + 56));
$l1 = (namespace\__loadI64($l3 + 64));
namespace\__store24($l0, (namespace\__loadI64($l3 + 72)), $l1, $l2);
B432:
namespace\__storeI328((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l8);
B45:
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
return;
B44:
namespace\f48(1626211662, 90);
namespace\__trap();
}
}
