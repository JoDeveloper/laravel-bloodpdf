<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1167 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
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
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l1 + 3112));
if ((($l4 === 0))) { goto B16; }
$l5 = 0;
$l6 = (namespace\__loadI64($l1 + 1424));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B22; }
$l5 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B22:
$l7 = (namespace\__loadI64($l1 + 264));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B31; }
$l8 = (namespace\__loadI32($l1 + 256));
$l5 = ($l8 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64((($l5 + 2352) & 0xFFFFFFFF)));
$l10 = ((($l9 >> 56) & 255)) & 31;
$l11 = (namespace\__loadI64((($l5 + 2344) & 0xFFFFFFFF)));
if (((((($l9 < -6917529027641081856)) ? $l10 : $l11) === 0))) { goto B16; }
F547::run(($l3 + 8) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $l2);
$l12 = (namespace\__loadI64($l3 + 8));
if (((($l12 & 255) !== 1))) { goto B48; }
$l2 = 0;
$l12 = (($l12 >> 32) & 4294967295);
if ((!(($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B54; }
$l2 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (((($l12 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B54:
if ((!(($l2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B62; }
namespace\__storeI32($l3 + 28, 0);
$l2 = ($l8 + ((($l2 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64((($l2 + 2352) & 0xFFFFFFFF)));
$l13 = (int)(($l7 === 0));
$l6 = ($l13) ? 0 : -5764607523034234880;
namespace\__storeI64($l3 + 40, $l6);
$l8 = ($l2 + 2336) & 0xFFFFFFFF;
$t19 = namespace\__loadI32($l8);
$l14 = (int)(($l7 < -6917529027641081856));
$l8 = ($l14) ? $l8 : $t19;
namespace\__storeI32($l3 + 24, $l8);
$t20 = namespace\__loadI64((($l2 + 2344) & 0xFFFFFFFF));
$l7 = ($l14) ? (((($l7 >> 56) & 255)) & 31) : $t20;
namespace\__storeI64($l3 + 32, $l7);
if (($l13)) { goto B47; }
namespace\f73(($l3 + 24) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64((($l5 + 2352) & 0xFFFFFFFF)));
$l10 = ((($l9 >> 56) & 255)) & 31;
$l11 = (namespace\__loadI64((($l5 + 2344) & 0xFFFFFFFF)));
$l6 = (namespace\__loadI64($l3 + 40));
$l7 = (namespace\__loadI64($l3 + 32));
$l8 = (namespace\__loadI32($l3 + 24));
goto B47;
B62:
namespace\f48(58792872, 41);
namespace\__trap();
B48:
$l6 = 0;
namespace\__storeI64($l3 + 28, 0);
$l8 = 1097744;
namespace\__storeI32($l3 + 24, 1097744);
namespace\__storeI64($l3 + 36, 0);
namespace\__storeI32($l3 + 44, 0);
$l7 = 0;
B47:
$l2 = ($l5 + 2336) & 0xFFFFFFFF;
$l13 = (int)(($l9 < -6917529027641081856));
$l14 = (int)(($l6 < -6917529027641081856));
$l9 = ($l14) ? (((($l6 >> 56) & 255)) & 31) : $l7;
if ((((($l13) ? $l10 : $l11) === $l9))) { goto B109; }
$l13 = 0;
goto B108;
B109:
if (((((int)(($l9 === 0))) === 0))) { goto B118; }
$l13 = 1;
goto B108;
B118:
$t29 = namespace\__loadI32($l2);
$l13 = (int)(((namespace\f21(($l13) ? $l2 : $t29, ($l14) ? (($l3 + 24) & 0xFFFFFFFF) : $l8, ($l9 & 0xFFFFFFFF))) === 0));
B108:
if ((($l6 < 1))) { goto B128; }
namespace\f64(($l3 + 24) & 0xFFFFFFFF);
B128:
$l8 = 0;
if (($l13)) { goto B15; }
$l9 = (namespace\__loadI64((($l5 + 2352) & 0xFFFFFFFF)));
$t34 = namespace\__loadI64((($l5 + 2344) & 0xFFFFFFFF));
$l14 = (int)(($l9 < -6917529027641081856));
$l6 = ($l14) ? (((($l9 >> 56) & 255)) & 31) : $t34;
$l13 = ($l6 & 0xFFFFFFFF);
$t35 = namespace\__loadI32((($l5 + 2336) & 0xFFFFFFFF));
$l5 = ($l14) ? $l2 : $t35;
$l1 = (namespace\__loadI32($l1 + 3104));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B15; }
$l9 = (namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF)));
$t39 = namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l9 < -6917529027641081856));
if ((((($l2) ? (((($l9 >> 56) & 255)) & 31) : $t39) !== $l6))) { goto B151; }
if ((($l6 === 0))) { goto B150; }
$t42 = namespace\__loadI32($l1);
if ((((namespace\f21(($l2) ? $l1 : $t42, $l5, $l13)) === 0))) { goto B150; }
B151:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l1 = ($l1 + 40) & 0xFFFFFFFF;
continue 1;
B150:
break;
}
namespace\__storeF64($l0 + 16, (namespace\__loadF64($l1 + 32)));
namespace\__storeF64($l0 + 8, (namespace\__loadF64($l1 + 24)));
$l8 = 1;
goto B15;
B31:
namespace\f48(58792872, 14);
namespace\__trap();
B16:
$l8 = 0;
B15:
namespace\__storeI328($l0, $l8);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
