<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F271 {
public static function run($l0, $l1, $l2, $l3) {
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
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f65($l4, $l2);
$l5 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 40, $l5);
$l6 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l4 + 32, $l6);
namespace\__storeI32($l4 + 28, (namespace\__loadI32($l4 + 4)));
$l2 = (namespace\__loadI32($l4));
namespace\__storeI32($l4 + 24, $l2);
$l7 = ((($l5 >> 56) & 255)) & 31;
if (((((namespace\f66(($l4 + 24) & 0xFFFFFFFF, 1233304)) & 1) === 0))) { goto B33; }
$l6 = (($l5 < -6917529027641081856)) ? $l7 : $l6;
if ((!((10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B31; }
if ((($l6 === 11))) { goto B40; }
$t8 = namespace\__loadI328S(((((($l5 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l2) + 11) & 0xFFFFFFFF));
if (((($t8 >= 0x80000000 ? $t8 - 0x100000000 : $t8) <= namespace\__s32(4294967231)))) { goto B30; }
B40:
$l7 = (\is_int($v64 = $l6 + -11) ? $v64 : namespace\__add64($l6, -11));
$l8 = (((($l5 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l2) + 11) & 0xFFFFFFFF;
goto B32;
B33:
$l9 = (int)(($l5 < -6917529027641081856));
$l7 = ($l9) ? $l7 : $l6;
$l8 = ($l9) ? (($l4 + 24) & 0xFFFFFFFF) : $l2;
B32:
$l10 = ($l0 + 8) & 0xFFFFFFFF;
$l11 = ($l7 & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l1 + 8));
$l6 = 0;
$l2 = 96;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 !== $l6))) { goto B66; }
$l6 = 0;
$l2 = 0;
goto B61;
B66:
$l9 = ((namespace\__loadI32($l1)) + $l2) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64((($l9 + 16) & 0xFFFFFFFF)));
$t14 = namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l13 < -6917529027641081856));
if ((((($l14) ? (((($l13 >> 56) & 255)) & 31) : $t14) !== $l7))) { goto B74; }
if ((($l7 === 0))) { goto B73; }
$t17 = namespace\__loadI32($l9);
if ((((namespace\f21(($l14) ? $l9 : $t17, $l8, $l11)) === 0))) { goto B63; }
B74:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l2 = ($l2 + 136) & 0xFFFFFFFF;
continue 1;
B73:
break;
}
$l2 = ($l9 + 4294967200) & 0xFFFFFFFF;
goto B62;
B63:
$l2 = ($l9 + 4294967200) & 0xFFFFFFFF;
B62:
if ((($l5 < 1))) { goto B101; }
namespace\f64(($l4 + 24) & 0xFFFFFFFF);
B101:
F2395::run($l10, $l2, $l3, $l6);
goto B29;
B61:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l6))) { goto B109; }
$l9 = ((namespace\__loadI32($l1)) + $l2) & 0xFFFFFFFF;
if (((F2396::run(($l9 + 96) & 0xFFFFFFFF, $l8, $l7)) & 1)) { goto B114; }
$l2 = ($l2 + 136) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
B114:
break;
}
if ((((namespace\__loadI64($l4 + 40)) < 1))) { goto B126; }
namespace\f64(($l4 + 24) & 0xFFFFFFFF);
B126:
F2395::run($l10, $l9, $l3, $l6);
goto B29;
B109:
$l2 = 0;
if ((((namespace\__loadI64($l4 + 40)) < 1))) { goto B28; }
namespace\f64(($l4 + 24) & 0xFFFFFFFF);
goto B28;
B31:
namespace\f48(1328180666, 10);
namespace\__trap();
B30:
namespace\f52(1328180666, 10);
namespace\__trap();
B29:
$l2 = 1;
B28:
namespace\__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
