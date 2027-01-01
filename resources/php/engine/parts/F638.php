<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F638 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 1344) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$t0 = __loadI32(0 + 1298696);
$l12 = $t0;
$t1 = __loadI64(0 + 1297104);
$l13 = $t1;
F57::run(($l11 + 320) & 0xFFFFFFFF, (int)(($l12 === 0)), $l13);
$t2 = __loadI64(0 + 1298464);
$l14 = $t2;
__storeI64($l11 + 312, $l14);
do {
$t3 = ($l14 === 0);
if ($t3) { break 1; }
__storeI64(0 + 1298464, 0);
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t4 = (($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < __s32(0));
if ($t4) { break 1; }
$l14 = $l2;
$t5 = !__ltu64(((\is_int($v64 = $l1 + $l14) ? $v64 : __add64($l1, $l14))), 4294967296);
if ($t5) { break 1; }
do {
$t6 = $l1;
if ($t6) { break 1; }
$t7 = $l2;
if ($t7) { break 3; }
} while (false);
$t8 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < __s32(0));
if ($t8) { break 3; }
$l15 = $l4;
$t9 = !__ltu64(((\is_int($v64 = $l3 + $l15) ? $v64 : __add64($l3, $l15))), 4294967296);
if ($t9) { break 3; }
do {
$t10 = $l3;
if ($t10) { break 1; }
$t11 = $l4;
if ($t11) { break 5; }
} while (false);
$t12 = (($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6) < __s32(0));
if ($t12) { break 5; }
$l16 = $l6;
$t13 = !__ltu64(((\is_int($v64 = $l5 + $l16) ? $v64 : __add64($l5, $l16))), 4294967296);
if ($t13) { break 5; }
do {
$t14 = $l5;
if ($t14) { break 1; }
$t15 = $l6;
if ($t15) { break 7; }
} while (false);
$t16 = (($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) < __s32(0));
if ($t16) { break 7; }
$l17 = $l8;
$t17 = !__ltu64(((\is_int($v64 = $l7 + $l17) ? $v64 : __add64($l7, $l17))), 4294967296);
if ($t17) { break 7; }
do {
$t18 = $l7;
if ($t18) { break 1; }
$t19 = $l8;
if ($t19) { break 9; }
} while (false);
F174::run(($l11 + 856) & 0xFFFFFFFF, $l0);
$l18 = 4294967295;
if (($addr = $l11 + 856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$t21 = ($t20 === 0);
if ($t21) { break 23; }
__copy($__bloodpdfEngineM, ($l11 + 544) & 0xFFFFFFFF, ($l11 + 864) & 0xFFFFFFFF, 312);
$t22 = ($l2 === 0);
if ($t22) { break 15; }
F639::run(($l11 + 288) & 0xFFFFFFFF, $l1, $l14);
if (($addr = $l11 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 528, $t23);
if (($addr = $l11 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 520, $t24);
if (($addr = $l11 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 512, $t25);
F65::run(($l11 + 264) & 0xFFFFFFFF, ($l11 + 512) & 0xFFFFFFFF);
if (($addr = $l11 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t26;
__storeI64($l11 + 1312, $l19);
if (($addr = $l11 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1304, $t27);
if (($addr = $l11 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1296, $t28);
F640::run(($l11 + 240) & 0xFFFFFFFF, ($l11 + 1296) & 0xFFFFFFFF);
if (($addr = $l11 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t29;
if (($addr = $l11 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t30;
if (($addr = $l11 + 244) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t31;
if (($addr = $l11 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t32;
do {
$t33 = ($l19 < 1);
if ($t33) { break 1; }
F64::run(($l11 + 1296) & 0xFFFFFFFF);
} while (false);
__storeI32($l11 + 460, $l6);
__storeI64($l11 + 472, $l14);
__storeI64($l11 + 464, $l20);
__storeI32($l11 + 456, $l2);
do {
$l6 = (int)(($l14 < -6917529027641081856));
$l20 = __add64((($l6) ? (((($l14 >> 56) & 255)) & 31) : $l20), -2);
$t34 = ((5 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t34) { break 1; }
$l6 = ($l6) ? (($l11 + 456) & 0xFFFFFFFF) : $l2;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t35 = ($l20 & 0xFFFFFFFF);
if ($t35 === 0) { break 1; } elseif ($t35 === 1) { break 13; } elseif ($t35 === 2) { break 13; } elseif ($t35 === 3) { break 12; } elseif ($t35 === 4) { break 2; } elseif ($t35 === 5) { break 10; } else { break 1; }
} while (false);
$t36 = __loadI648U(((((($l14 < -6917529027641081856)) ? (($l11 + 456) & 0xFFFFFFFF) : $l2) + 1) & 0xFFFFFFFF));
$t37 = __loadI648U($l6);
$l20 = __rotl64((__add64((($t36 << (8 & 63)) | $t37), -12385)), 56);
$t38 = ((6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t38) { break 12; }
$t39 = ($l20 & 0xFFFFFFFF);
if ($t39 === 0) { break 2; } elseif ($t39 === 1) { break 3; } elseif ($t39 === 2) { break 4; } elseif ($t39 === 3) { break 5; } elseif ($t39 === 4) { break 6; } elseif ($t39 === 5) { break 7; } elseif ($t39 === 6) { break 8; } else { break 2; }
} while (false);
$t40 = __loadI6432U(((((($l14 < -6917529027641081856)) ? (($l11 + 456) & 0xFFFFFFFF) : $l2) + 2) & 0xFFFFFFFF));
$t41 = __loadI6432U($l6);
$l20 = ($t40 << (32 & 63)) | $t41;
$t42 = ($l20 === 8243108373900584300);
if ($t42) { break 9; }
$t43 = ($l20 !== 8243122736490374508);
if ($t43) { break 11; }
do {
$t44 = ($l14 < 1);
if ($t44) { break 1; }
F64::run(($l11 + 456) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 536, 4648594424748572672);
break 24;
} while (false);
do {
$t45 = ($l14 < 1);
if ($t45) { break 1; }
F64::run(($l11 + 456) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 536, 4657460754573563003);
$l2 = 0;
$l6 = 1;
$l14 = 4659629981064002273;
break 24;
} while (false);
do {
$t46 = ($l14 < 1);
if ($t46) { break 1; }
F64::run(($l11 + 456) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 536, 4655120158200818565);
$l2 = 0;
$l6 = 1;
$l14 = 4657460754573563003;
break 23;
} while (false);
do {
$t47 = ($l14 < 1);
if ($t47) { break 1; }
F64::run(($l11 + 456) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 536, 4652950909720146739);
$l2 = 0;
$l6 = 1;
$l14 = 4655120158200818565;
break 22;
} while (false);
do {
$t48 = ($l14 < 1);
if ($t48) { break 1; }
F64::run(($l11 + 456) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 536, 4650616558573448069);
$l2 = 0;
$l6 = 1;
$l14 = 4652950909720146739;
break 21;
} while (false);
do {
$t49 = ($l14 < 1);
if ($t49) { break 1; }
F64::run(($l11 + 456) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 536, 4648447354073241354);
$l2 = 0;
$l6 = 1;
$l14 = 4650616558573448069;
break 20;
} while (false);
do {
$t50 = ($l14 < 1);
if ($t50) { break 1; }
F64::run(($l11 + 456) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 536, 4646088066002824724);
$l2 = 0;
$l6 = 1;
$l14 = 4648447354073241354;
break 19;
} while (false);
do {
$t51 = ($l14 < 1);
if ($t51) { break 1; }
F64::run(($l11 + 456) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 536, 4643943754445870858);
$l2 = 0;
$l6 = 1;
$l14 = 4646088066002824724;
break 18;
} while (false);
$t52 = __loadI6432U(((((($l14 < -6917529027641081856)) ? (($l11 + 456) & 0xFFFFFFFF) : $l2) + 3) & 0xFFFFFFFF));
$t53 = __loadI6432U($l6);
$t54 = ((($t52 << (32 & 63)) | $t53) !== 7235436787812950388);
if ($t54) { break 3; }
do {
$t55 = ($l14 < 1);
if ($t55) { break 1; }
F64::run(($l11 + 456) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 536, 4650177721492570112);
$l2 = 0;
$l6 = 1;
$l14 = 4653098024375943168;
break 17;
} while (false);
do {
$t56 = ($l14 < 1);
if ($t56) { break 1; }
F64::run(($l11 + 456) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 536, 4653098024375943168);
break 15;
} while (false);
$t57 = __loadI6432U(((((($l14 < -6917529027641081856)) ? (($l11 + 456) & 0xFFFFFFFF) : $l2) + 1) & 0xFFFFFFFF));
$t58 = __loadI6432U($l6);
$t59 = ((($t57 << (32 & 63)) | $t58) === 7809636913960674668);
if ($t59) { break 10; }
} while (false);
$t60 = F341::run(($l11 + 456) & 0xFFFFFFFF, 1219376);
$t61 = (($t60 & 1) === 0);
if ($t61) { break 10; }
F641::run(($l11 + 1320) & 0xFFFFFFFF, ($l11 + 456) & 0xFFFFFFFF, 1219376);
if (($addr = $l11 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t63 = ($t62 >= 1);
if ($t63) { break 11; }
break 12;
} while (false);
F51::run(1176104254, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F51::run(1176104254, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F51::run(1176104254, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F51::run(1176104254, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F51::run(1176104254, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F51::run(1176104254, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F51::run(1176104254, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F51::run(1176104254, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t64 = ($l14 < 1);
if ($t64) { break 1; }
F64::run(($l11 + 456) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 536, 4648594424748572672);
$l2 = 0;
$l6 = 1;
$l14 = 4652077677585367040;
break 5;
} while (false);
$l19 = 0;
do {
do {
if (($addr = $l11 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t65;
if (($addr = $l11 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l14 < -6917529027641081856));
$l21 = ($l6) ? (((($l14 >> 56) & 255)) & 31) : $t66;
$t67 = ($l21 !== 0);
if ($t67) { break 1; }
__storeI64($l11 + 1336, 0);
__storeI64($l11 + 1328, 0);
__storeI64($l11 + 1320, 0);
break 2;
} while (false);
if (($addr = $l11 + 456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t68;
$l2 = 0;
F78::run(($l11 + 216) & 0xFFFFFFFF, 0, 0, 0, 24, (((63 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? 16 : 4, 0, 2291520327);
__storeI64($l11 + 424, 0);
__storeI32($l11 + 420, 0);
if (($addr = $l11 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 432, $t69);
if (($addr = $l11 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l11 + 416, $t70);
$l8 = ($l6) ? (($l11 + 456) & 0xFFFFFFFF) : $l8;
$l22 = 0;
do {
do {
do {
do {
do {
$t71 = (($l21 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN));
if ($t71) { break 1; }
$l23 = (\is_int($v64 = $l21 + -64) ? $v64 : __add64($l21, -64));
$l19 = 0;
$l2 = 0;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t72 = (($l23 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t72) { break 2; }
$t73 = !__ltu64(31, ((\is_int($v64 = $l21 - $l22) ? $v64 : __sub64($l21, $l22))));
if ($t73) { break 6; }
$l14 = $l22 | 32;
$t74 = !__ltu64(31, ((\is_int($v64 = $l21 - $l14) ? $v64 : __sub64($l21, $l14))));
if ($t74) { break 5; }
do {
do {
do {
$l6 = ($l8 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l6 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t75 = \ord($__bloodpdfEngineM[$addr]);
$l24 = $t75;
$l1 = $l24 & 15;
if (($addr = $l6 + 17) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t76 = \ord($__bloodpdfEngineM[$addr]);
$t77 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t76;
$l1 = $l24 & 15;
if (($addr = $l6 + 19) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t78 = \ord($__bloodpdfEngineM[$addr]);
$t79 = $t77 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t78;
$l1 = $l24 & 15;
if (($addr = $l6 + 18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t80 = \ord($__bloodpdfEngineM[$addr]);
$t81 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t80;
$l1 = $l24 & 15;
if (($addr = $l6 + 20) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t82 = \ord($__bloodpdfEngineM[$addr]);
$t83 = $t79 | ($t81 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF));
$l24 = $t82;
$l1 = $l24 & 15;
if (($addr = $l6 + 21) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t84 = \ord($__bloodpdfEngineM[$addr]);
$t85 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t84;
$l1 = $l24 & 15;
if (($addr = $l6 + 23) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t86 = \ord($__bloodpdfEngineM[$addr]);
$t87 = $t85 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t86;
$l1 = $l24 & 15;
if (($addr = $l6 + 22) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t88 = \ord($__bloodpdfEngineM[$addr]);
$t89 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t88;
$l1 = $l24 & 15;
if (($addr = $l6 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t90 = \ord($__bloodpdfEngineM[$addr]);
$t91 = $t83 | ((($t87 | ($t89 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF);
$l24 = $t90;
$l1 = $l24 & 15;
if (($addr = $l6 + 29) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t92 = \ord($__bloodpdfEngineM[$addr]);
$t93 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t92;
$l1 = $l24 & 15;
if (($addr = $l6 + 31) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t94 = \ord($__bloodpdfEngineM[$addr]);
$t95 = $t93 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t94;
$l1 = $l24 & 15;
if (($addr = $l6 + 30) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t96 = \ord($__bloodpdfEngineM[$addr]);
$t97 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t96;
$l1 = $l24 & 15;
if (($addr = $l6 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t98 = \ord($__bloodpdfEngineM[$addr]);
$t99 = (($t95 | ($t97 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF;
$l24 = $t98;
$l1 = $l24 & 15;
if (($addr = $l6 + 25) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t100 = \ord($__bloodpdfEngineM[$addr]);
$t101 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t100;
$l1 = $l24 & 15;
if (($addr = $l6 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t102 = \ord($__bloodpdfEngineM[$addr]);
$t103 = $t101 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t102;
$l1 = $l24 & 15;
if (($addr = $l6 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t104 = \ord($__bloodpdfEngineM[$addr]);
$t105 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t104;
$l1 = $l24 & 15;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t106 = \ord($__bloodpdfEngineM[$addr]);
$t107 = (($t91 | ($t99 | ((($t103 | ($t105 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) << (48 & 63);
$l24 = $t106;
$l1 = $l24 & 15;
if (($addr = $l6 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t108 = \ord($__bloodpdfEngineM[$addr]);
$t109 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t108;
$l1 = $l24 & 15;
if (($addr = $l6 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t110 = \ord($__bloodpdfEngineM[$addr]);
$t111 = $t109 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t110;
$l1 = $l24 & 15;
if (($addr = $l6 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t112 = \ord($__bloodpdfEngineM[$addr]);
$t113 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t112;
$l1 = $l24 & 15;
if (($addr = $l6 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t114 = \ord($__bloodpdfEngineM[$addr]);
$t115 = $t111 | ($t113 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF));
$l24 = $t114;
$l1 = $l24 & 15;
if (($addr = $l6 + 5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t116 = \ord($__bloodpdfEngineM[$addr]);
$t117 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t116;
$l1 = $l24 & 15;
if (($addr = $l6 + 6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t118 = \ord($__bloodpdfEngineM[$addr]);
$t119 = $t117 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t118;
$l1 = $l24 & 15;
if (($addr = $l6 + 7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t120 = \ord($__bloodpdfEngineM[$addr]);
$t121 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF;
$l24 = $t120;
$l1 = $l24 & 15;
if (($addr = $l6 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t122 = \ord($__bloodpdfEngineM[$addr]);
$t123 = ($t115 | ((($t119 | (($t121 - ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255;
$l24 = $t122;
$l1 = $l24 & 15;
if (($addr = $l6 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t124 = \ord($__bloodpdfEngineM[$addr]);
$t125 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t124;
$l1 = $l24 & 15;
if (($addr = $l6 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t126 = \ord($__bloodpdfEngineM[$addr]);
$t127 = $t125 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t126;
$l1 = $l24 & 15;
if (($addr = $l6 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t128 = \ord($__bloodpdfEngineM[$addr]);
$t129 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF;
$l24 = $t128;
$l1 = $l24 & 15;
if (($addr = $l6 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t130 = \ord($__bloodpdfEngineM[$addr]);
$t131 = (($t127 | (($t129 - ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF;
$l24 = $t130;
$l1 = $l24 & 15;
if (($addr = $l6 + 9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t132 = \ord($__bloodpdfEngineM[$addr]);
$t133 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t132;
$l1 = $l24 & 15;
if (($addr = $l6 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t134 = \ord($__bloodpdfEngineM[$addr]);
$t135 = $t133 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t134;
$l1 = $l24 & 15;
if (($addr = $l6 + 10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t136 = \ord($__bloodpdfEngineM[$addr]);
$t137 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l1 = $t136;
$l6 = $l1 & 15;
$t138 = $t107 | (((($t123 | ($t131 | ((($t135 | ($t137 | ((((int)(((((((($l6) ? 0 : 32) | ((($l6 === 9)) ? 9 : 0)) | ((($l6 === 10)) ? 10 : 0)) | ((($l6 === 12)) ? 12 : 0)) | ((($l6 === 13)) ? 13 : 0)) === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (32 & 63));
$l6 = ($l8 + (($l22 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l6 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t139 = \ord($__bloodpdfEngineM[$addr]);
$l24 = $t139;
$l1 = $l24 & 15;
if (($addr = $l6 + 17) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t140 = \ord($__bloodpdfEngineM[$addr]);
$t141 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t140;
$l1 = $l24 & 15;
if (($addr = $l6 + 19) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t142 = \ord($__bloodpdfEngineM[$addr]);
$t143 = $t141 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t142;
$l1 = $l24 & 15;
if (($addr = $l6 + 18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t144 = \ord($__bloodpdfEngineM[$addr]);
$t145 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t144;
$l1 = $l24 & 15;
if (($addr = $l6 + 20) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t146 = \ord($__bloodpdfEngineM[$addr]);
$t147 = $t143 | ($t145 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF));
$l24 = $t146;
$l1 = $l24 & 15;
if (($addr = $l6 + 21) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t148 = \ord($__bloodpdfEngineM[$addr]);
$t149 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t148;
$l1 = $l24 & 15;
if (($addr = $l6 + 23) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t150 = \ord($__bloodpdfEngineM[$addr]);
$t151 = $t149 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t150;
$l1 = $l24 & 15;
if (($addr = $l6 + 22) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t152 = \ord($__bloodpdfEngineM[$addr]);
$t153 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t152;
$l1 = $l24 & 15;
if (($addr = $l6 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t154 = \ord($__bloodpdfEngineM[$addr]);
$t155 = $t147 | ((($t151 | ($t153 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF);
$l24 = $t154;
$l1 = $l24 & 15;
if (($addr = $l6 + 29) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t156 = \ord($__bloodpdfEngineM[$addr]);
$t157 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t156;
$l1 = $l24 & 15;
if (($addr = $l6 + 31) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t158 = \ord($__bloodpdfEngineM[$addr]);
$t159 = $t157 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t158;
$l1 = $l24 & 15;
if (($addr = $l6 + 30) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t160 = \ord($__bloodpdfEngineM[$addr]);
$t161 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t160;
$l1 = $l24 & 15;
if (($addr = $l6 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t162 = \ord($__bloodpdfEngineM[$addr]);
$t163 = (($t159 | ($t161 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF;
$l24 = $t162;
$l1 = $l24 & 15;
if (($addr = $l6 + 25) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t164 = \ord($__bloodpdfEngineM[$addr]);
$t165 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t164;
$l1 = $l24 & 15;
if (($addr = $l6 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t166 = \ord($__bloodpdfEngineM[$addr]);
$t167 = $t165 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t166;
$l1 = $l24 & 15;
if (($addr = $l6 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t168 = \ord($__bloodpdfEngineM[$addr]);
$t169 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t168;
$l1 = $l24 & 15;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t170 = \ord($__bloodpdfEngineM[$addr]);
$t171 = ((($t155 | ($t163 | ((($t167 | ($t169 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (16 & 63);
$l24 = $t170;
$l1 = $l24 & 15;
if (($addr = $l6 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t172 = \ord($__bloodpdfEngineM[$addr]);
$t173 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t172;
$l1 = $l24 & 15;
if (($addr = $l6 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t174 = \ord($__bloodpdfEngineM[$addr]);
$t175 = $t173 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t174;
$l1 = $l24 & 15;
if (($addr = $l6 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t176 = \ord($__bloodpdfEngineM[$addr]);
$t177 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t176;
$l1 = $l24 & 15;
if (($addr = $l6 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t178 = \ord($__bloodpdfEngineM[$addr]);
$t179 = $t175 | ($t177 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF));
$l24 = $t178;
$l1 = $l24 & 15;
if (($addr = $l6 + 5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t180 = \ord($__bloodpdfEngineM[$addr]);
$t181 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t180;
$l1 = $l24 & 15;
if (($addr = $l6 + 6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t182 = \ord($__bloodpdfEngineM[$addr]);
$t183 = $t181 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t182;
$l1 = $l24 & 15;
if (($addr = $l6 + 7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t184 = \ord($__bloodpdfEngineM[$addr]);
$t185 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF;
$l24 = $t184;
$l1 = $l24 & 15;
if (($addr = $l6 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t186 = \ord($__bloodpdfEngineM[$addr]);
$t187 = ($t179 | ((($t183 | (($t185 - ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255;
$l24 = $t186;
$l1 = $l24 & 15;
if (($addr = $l6 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t188 = \ord($__bloodpdfEngineM[$addr]);
$t189 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t188;
$l1 = $l24 & 15;
if (($addr = $l6 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t190 = \ord($__bloodpdfEngineM[$addr]);
$t191 = $t189 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t190;
$l1 = $l24 & 15;
if (($addr = $l6 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t192 = \ord($__bloodpdfEngineM[$addr]);
$t193 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF;
$l24 = $t192;
$l1 = $l24 & 15;
if (($addr = $l6 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t194 = \ord($__bloodpdfEngineM[$addr]);
$t195 = (($t191 | (($t193 - ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF;
$l24 = $t194;
$l1 = $l24 & 15;
if (($addr = $l6 + 9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t196 = \ord($__bloodpdfEngineM[$addr]);
$t197 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t196;
$l1 = $l24 & 15;
if (($addr = $l6 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t198 = \ord($__bloodpdfEngineM[$addr]);
$t199 = $t197 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t198;
$l1 = $l24 & 15;
if (($addr = $l6 + 10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t200 = \ord($__bloodpdfEngineM[$addr]);
$t201 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l1 = $t200;
$l6 = $l1 & 15;
$l20 = $t138 | ($t171 | ((($t187 | ($t195 | ((($t199 | ($t201 | ((((int)(((((((($l6) ? 0 : 32) | ((($l6 === 9)) ? 9 : 0)) | ((($l6 === 10)) ? 10 : 0)) | ((($l6 === 12)) ? 12 : 0)) | ((($l6 === 13)) ? 13 : 0)) === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535));
$l14 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$t202 = ((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t202) { break 1; }
do {
$t203 = ($l14 & 0xFFFFFFFF);
if ($t203 === 0) { break 1; } elseif ($t203 === 1) { break 3; } else { break 1; }
} while (false);
$l6 = $l2 & 1;
$l2 = 0;
$t204 = ($l6 === 0);
if ($t204) { break 3; }
$t205 = (($l22 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t205) { break 7; }
F642::run(($l11 + 192) & 0xFFFFFFFF, ($l8 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l22 - $l19) ? $v64 : __sub64($l22, $l19)), 2291520327);
if (($addr = $l11 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t206;
if (($addr = $l11 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t207;
if (($addr = $l11 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t208;
$t209 = F74::run(($l11 + 416) & 0xFFFFFFFF, 24, 2291520327);
$l6 = $t209;
__storeI64($l6 + 16, $l25);
__storeI64($l6 + 8, $l20);
__storeI64($l6, $l14);
break 3;
} while (false);
$l14 = $l20 ^ -1;
$l14 = (($l14 << (1 & 63)) | ($l2 & 1)) ^ $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t210 = ($l14 === 0);
if ($t210) { break 3; }
$l20 = (__ctz64($l14)) | $l22;
do {
do {
$t211 = $l2 & 1;
if ($t211) { break 1; }
$l19 = $l20;
break 2;
} while (false);
$t212 = (($l20 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t212) { break 7; }
$t213 = (($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t213) { break 7; }
F642::run(($l11 + 168) & 0xFFFFFFFF, ($l8 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l20 - $l19) ? $v64 : __sub64($l20, $l19)), 2291520327);
if (($addr = $l11 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t214;
if (($addr = $l11 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t215;
if (($addr = $l11 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t216;
$t217 = F74::run(($l11 + 416) & 0xFFFFFFFF, 24, 2291520327);
$l6 = $t217;
__storeI64($l6 + 16, $l26);
__storeI64($l6 + 8, $l25);
__storeI64($l6, $l20);
} while (false);
$l2 = $l2 ^ 1;
$l14 = ((\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1))) & $l14;
continue 1;
}
} while (false);
$l19 = ($l2 & 1) ? $l19 : $l22;
$l2 = 1;
} while (false);
$l22 = (\is_int($v64 = $l22 + 64) ? $v64 : __add64($l22, 64));
continue 1;
}
} while (false);
$l20 = ((($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l21 : $l22;
$l6 = ($l8 + (($l22 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t218 = ($l20 === $l22);
if ($t218) { break 1; }
$t219 = __loadI648U($l6);
$l14 = $t219;
$l1 = ((int)((($l14 ^ \PHP_INT_MIN) < (33 ^ \PHP_INT_MIN)))) & (((__shru64(4294981120, $l14)) & 0xFFFFFFFF));
$t220 = ($l1 !== 1);
if ($t220) { break 2; }
$t221 = (($l2 & 1) === 0);
if ($t221) { break 5; }
$t222 = (($l22 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t222) { break 3; }
F642::run(($l11 + 144) & 0xFFFFFFFF, ($l8 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l22 - $l19) ? $v64 : __sub64($l22, $l19)), 2291520327);
if (($addr = $l11 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t223;
if (($addr = $l11 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t224;
if (($addr = $l11 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t225;
$t226 = F74::run(($l11 + 416) & 0xFFFFFFFF, 24, 2291520327);
$l2 = $t226;
__storeI64($l2 + 16, $l26);
__storeI64($l2 + 8, $l25);
__storeI64($l2, $l14);
break 5;
} while (false);
do {
$t227 = (($l2 & 1) === 0);
if ($t227) { break 1; }
$t228 = (($l21 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t228) { break 4; }
F642::run(($l11 + 120) & 0xFFFFFFFF, ($l8 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l21 - $l19) ? $v64 : __sub64($l21, $l19)), 2291520327);
if (($addr = $l11 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t229;
if (($addr = $l11 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t230;
if (($addr = $l11 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t231;
$t232 = F74::run(($l11 + 416) & 0xFFFFFFFF, 24, 2291520327);
$l2 = $t232;
__storeI64($l2 + 16, $l19);
__storeI64($l2 + 8, $l20);
__storeI64($l2, $l14);
} while (false);
if (($addr = $l11 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1336, $t233);
if (($addr = $l11 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1328, $t234);
if (($addr = $l11 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1320, $t235);
if (($addr = $l11 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t236;
break 10;
} while (false);
$l19 = ($l2 & 1) ? $l19 : $l22;
break 3;
} while (false);
F48::run(1145760163, 173);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1145760163, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1));
$l2 = $l1 ^ 1;
continue 1;
}
} while (false);
F48::run(1145760163, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1145760163, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(672609599, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(672609599, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t237 = ($l14 < 1);
if ($t237) { break 2; }
} while (false);
F64::run(($l11 + 456) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t238;
if (($addr = $l11 + 1320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t239;
do {
if (($addr = $l11 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t240;
$t241 = ($l20 === 2);
if ($t241) { break 1; }
F344::run($l2, $l20, $l14);
__storeI64($l11 + 432, 0);
__storeI64($l11 + 424, 25);
$l6 = 0;
__storeI32($l11 + 420, 0);
__storeI32($l11 + 416, 1090014);
F191::run(($l11 + 512) & 0xFFFFFFFF, ($l11 + 416) & 0xFFFFFFFF);
F186::run(($l11 + 416) & 0xFFFFFFFF, 1089603, 61, 1783298499);
if (($addr = $l11 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 536, $t242);
$l2 = 1;
if (($addr = $l11 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t243;
if (($addr = $l11 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t244;
break 3;
} while (false);
F643::run(($l11 + 416) & 0xFFFFFFFF, $l2);
do {
do {
do {
if (($addr = $l11 + 416) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t245 = \ord($__bloodpdfEngineM[$addr]);
$t246 = ($t245 === 0);
if ($t246) { break 1; }
F344::run($l2, 2, $l14);
if (($addr = $l11 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 536, $t247);
break 2;
} while (false);
if (($addr = $l11 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t248;
F643::run(($l11 + 416) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
F344::run($l2, 2, $l14);
if (($addr = $l11 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t249;
if (($addr = $l11 + 416) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t250 = \ord($__bloodpdfEngineM[$addr]);
$t251 = ($t250 === 0);
if ($t251) { break 2; }
__storeF64($l11 + 536, $l28);
} while (false);
if (($addr = $l11 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t252;
if (($addr = $l11 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t253;
$l2 = 1;
$l6 = 0;
break 3;
} while (false);
do {
$t254 = ($l27 < (72.0));
if ($t254) { break 1; }
$t255 = ($l28 < (72.0));
if ($t255) { break 1; }
__storeF64($l11 + 536, $l27);
$l14 = \unpack('q', \pack('e', $l28))[1];
$l2 = 0;
$l6 = 1;
break 3;
} while (false);
$l6 = 0;
__storeI32($l11 + 540, 0);
__storeI32($l11 + 536, 1050831);
$l20 = 0;
$l2 = 1;
$l14 = 43;
break 2;
} while (false);
$l2 = 0;
$l6 = 1;
$l14 = 4650177721492570112;
} while (false);
do {
if (($addr = $l11 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t257 = ($t256 < 1);
if ($t257) { break 1; }
F64::run(($l11 + 512) & 0xFFFFFFFF);
} while (false);
__storeI328($l11 + 456, $l2);
__storeI64($l11 + 480, $l20);
__storeI64($l11 + 472, $l14);
if (($addr = $l11 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t258;
__storeF64($l11 + 464, $l28);
$t259 = ($l6 === 0);
if ($t259) { break 2; }
__storeI64($l11 + 768, $l14);
__storeF64($l11 + 760, $l28);
} while (false);
$t260 = ($l4 === 0);
if ($t260) { break 6; }
F639::run(($l11 + 96) & 0xFFFFFFFF, $l3, $l15);
if (($addr = $l11 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 504, $t261);
if (($addr = $l11 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 496, $t262);
if (($addr = $l11 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 488, $t263);
__storeI64($l11 + 1320, 0);
__storeI64($l11 + 1328, 0);
__storeI64($l11 + 1336, 0);
F641::run(($l11 + 1296) & 0xFFFFFFFF, ($l11 + 488) & 0xFFFFFFFF, 1219376);
if (($addr = $l11 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t264;
if (($addr = $l11 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t265;
if (($addr = $l11 + 1296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t266;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t267 = ($l22 === $l26);
if ($t267) { break 1; }
F65::run(($l11 + 72) & 0xFFFFFFFF, ($l8 + (__mul32((($l22 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
if (($addr = $l11 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1216, $t268);
if (($addr = $l11 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1208, $t269);
if (($addr = $l11 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1200, $t270);
F641::run(($l11 + 1272) & 0xFFFFFFFF, ($l11 + 1200) & 0xFFFFFFFF, 1244232);
do {
if (($addr = $l11 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t272 = ($t271 < 1);
if ($t272) { break 1; }
F64::run(($l11 + 1200) & 0xFFFFFFFF);
} while (false);
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1));
if (($addr = $l11 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t273;
if (($addr = $l11 + 1280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t274;
$l20 = $l25;
if (($addr = $l11 + 1272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t275;
$l2 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t276 = ($l20 === 0);
if ($t276) { break 3; }
F65::run(($l11 + 48) & 0xFFFFFFFF, $l2);
if (($addr = $l11 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t277;
__storeI64($l11 + 1264, $l14);
if (($addr = $l11 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t278;
__storeI64($l11 + 1256, $l19);
if (($addr = $l11 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1248, $t279);
do {
do {
$t280 = (((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $l19) === 0);
if ($t280) { break 1; }
if (($addr = $l11 + 1264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t281;
__storeI64($l11 + 1192, $l19);
if (($addr = $l11 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1184, $t282);
if (($addr = $l11 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1176, $t283);
do {
do {
$t284 = ($l19 > 0);
if ($t284) { break 1; }
$t285 = ($l19 !== -5764607523034234880);
if ($t285) { break 2; }
} while (false);
F73::run(($l11 + 1176) & 0xFFFFFFFF);
} while (false);
do {
$t286 = ($l14 < 1);
if ($t286) { break 1; }
F64::run(($l11 + 1248) & 0xFFFFFFFF);
} while (false);
$t287 = F74::run(($l11 + 1320) & 0xFFFFFFFF, 24, 3726713121);
$l4 = $t287;
if (($addr = $l11 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t288);
if (($addr = $l11 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t289);
if (($addr = $l11 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t290);
break 2;
} while (false);
$t291 = ($l14 < 1);
if ($t291) { break 1; }
F64::run(($l11 + 1248) & 0xFFFFFFFF);
} while (false);
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F344::run($l8, $l26, $l21);
if (($addr = $l11 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t292;
$t293 = __ltu64(((\is_int($v64 = $l20 + -5) ? $v64 : __add64($l20, -5))), -4);
if ($t293) { break 6; }
__storeI64($l11 + 1240, 0);
__storeI64($l11 + 1232, 0);
__storeI64($l11 + 1224, 0);
if (($addr = $l11 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t294;
$l14 = $l20;
if (($addr = $l11 + 1320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t295;
$l2 = $l4;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t296 = ($l14 === 0);
if ($t296) { break 1; }
F643::run(($l11 + 416) & 0xFFFFFFFF, $l2);
if (($addr = $l11 + 416) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t297 = \ord($__bloodpdfEngineM[$addr]);
$t298 = ($t297 === 0);
if ($t298) { break 2; }
F344::run($l4, $l20, $l19);
do {
if (($addr = $l11 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t300 = ($t299 === 0);
if ($t300) { break 1; }
$t301 = __loadI6432U($l11 + 1224);
F85::run($t301);
} while (false);
if (($addr = $l11 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t302;
if (($addr = $l11 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t303;
if (($addr = $l11 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t304;
$l4 = 1;
$l2 = 0;
break 15;
} while (false);
F344::run($l4, $l20, $l19);
if (($addr = $l11 + 1224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t305;
if (($addr = $l11 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t306;
$t307 = ((3 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t307) { break 6; }
$t308 = ($l14 & 0xFFFFFFFF);
if ($t308 === 0) { break 5; } elseif ($t308 === 1) { break 3; } elseif ($t308 === 2) { break 4; } elseif ($t308 === 3) { break 7; } else { break 5; }
} while (false);
if (($addr = $l11 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t309;
$t310 = F74::run(($l11 + 1224) & 0xFFFFFFFF, 8, 3726713121);
__storeF64($t310, $l28);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t311;
$l4 = 0;
$l2 = 1;
if (($addr = $l11 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t313 = ($t312 === 0);
if ($t313) { break 9; }
F85::run($l6);
break 9;
} while (false);
$t314 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$l28 = $t314;
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t315;
$l4 = 0;
$l2 = 1;
if (($addr = $l11 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t317 = ($t316 === 0);
if ($t317) { break 7; }
F85::run($l6);
break 7;
} while (false);
F48::run(1863356560, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t318 = __loadF64((($l6 + 24) & 0xFFFFFFFF));
$l28 = $t318;
$t319 = __loadF64((($l6 + 16) & 0xFFFFFFFF));
$l27 = $t319;
$t320 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$l29 = $t320;
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t321;
$l4 = 0;
$l2 = 1;
if (($addr = $l11 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t323 = ($t322 === 0);
if ($t323) { break 8; }
F85::run($l6);
break 8;
} while (false);
$t324 = __loadF64((($l6 + 16) & 0xFFFFFFFF));
$l27 = $t324;
$t325 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$l28 = $t325;
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t326;
$l4 = 0;
$l2 = 1;
do {
if (($addr = $l11 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t328 = ($t327 === 0);
if ($t328) { break 1; }
F85::run($l6);
} while (false);
$l29 = $l28;
break 7;
} while (false);
F344::run($l6, $l25, $l15);
continue 1;
}
} while (false);
F644::run(($l11 + 456) & 0xFFFFFFFF);
F180::run(($l11 + 544) & 0xFFFFFFFF);
break 7;
} while (false);
$l29 = $l28;
$l30 = $l27;
break 3;
} while (false);
$l27 = $l28;
$l29 = $l28;
$l30 = $l28;
break 2;
} while (false);
if (($addr = $l11 + 1320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t329, $l20, $t330);
__storeI64($l11 + 432, 0);
__storeI64($l11 + 424, 18);
$l2 = 0;
__storeI32($l11 + 420, 0);
__storeI32($l11 + 416, 1089995);
F191::run(($l11 + 488) & 0xFFFFFFFF, ($l11 + 416) & 0xFFFFFFFF);
F186::run(($l11 + 416) & 0xFFFFFFFF, 1088884, 27, 3726713121);
$l4 = 1;
if (($addr = $l11 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t331 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t331;
if (($addr = $l11 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t332;
if (($addr = $l11 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t333;
} while (false);
do {
if (($addr = $l11 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t335 = ($t334 < 1);
if ($t335) { break 1; }
F64::run(($l11 + 488) & 0xFFFFFFFF);
} while (false);
__storeF64($l11 + 448, $l28);
__storeF64($l11 + 440, $l27);
__storeF64($l11 + 432, $l29);
__storeF64($l11 + 424, $l30);
__storeI328($l11 + 416, $l4);
$t336 = ($l2 === 0);
if ($t336) { break 2; }
__storeF64($l11 + 800, $l28);
__storeF64($l11 + 792, $l27);
__storeF64($l11 + 784, $l29);
__storeF64($l11 + 776, $l30);
} while (false);
F639::run(($l11 + 24) & 0xFFFFFFFF, $l5, $l16);
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t337;
if (($addr = $l11 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t338 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t338;
if (($addr = $l11 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t339;
if (($addr = $l11 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t340;
do {
if (($addr = $l11 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t342 = ($t341 < 1);
if ($t342) { break 1; }
F64::run(($l11 + 712) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 728, $l14);
__storeI64($l11 + 720, $l20);
__storeI32($l11 + 716, $l2);
__storeI32($l11 + 712, $l4);
F639::run($l11, $l7, $l17);
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t343 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t343;
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t344;
if (($addr = $l11 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t345;
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t346;
do {
if (($addr = $l11 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t347 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t348 = ($t347 < 1);
if ($t348) { break 1; }
F64::run(($l11 + 736) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 752, $l14);
__storeI64($l11 + 744, $l20);
__storeI32($l11 + 740, $l2);
__storeI32($l11 + 736, $l4);
__storeF64($l11 + 808, $l10);
__storeI328($l11 + 816, $l9 & 1);
__storeI328($l11 + 820, ($l9 >> (3 & 31)) & 1);
__storeI328($l11 + 819, (int)((($l9 & 4) === 0)));
__storeI328($l11 + 818, ($l9 >> (1 & 31)) & 1);
F179::run($l0, ($l11 + 544) & 0xFFFFFFFF);
$l18 = 0;
break 2;
} while (false);
F645::run(($l11 + 416) & 0xFFFFFFFF);
F180::run(($l11 + 544) & 0xFFFFFFFF);
} while (false);
do {
$t349 = __loadI32(0 + 1298696);
$t350 = ($t349 === 0);
if ($t350) { break 1; }
do {
do {
$t351 = __loadI32(0 + 1297096);
$t352 = $t351;
if ($t352) { break 1; }
__storeI64(0 + 1297104, $l13);
break 2;
} while (false);
F55::run($l13);
} while (false);
$t353 = $l12;
if ($t353) { break 1; }
F56::run();
} while (false);
F58::run(($l11 + 320) & 0xFFFFFFFF);
do {
$t354 = __loadI64(0 + 1298464);
if (($addr = $l11 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t355;
$t356 = ($t354 === $l14);
if ($t356) { break 1; }
__storeI64(0 + 1298464, $l14);
} while (false);
$__bloodpdfEngineG0 = ($l11 + 1344) & 0xFFFFFFFF;
return $l18;
}
}
