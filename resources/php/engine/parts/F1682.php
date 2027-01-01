<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1682 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l11 = 0;
$l12 = 0;
$l4 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l0);
$l5 = ($l5) ? $l0 : $t2;
$l7 = $l3 & 1;
$l8 = $l2 & 255;
$l9 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B27; }
$l11 = 1;
$l0 = (namespace\__loadI328U((($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((((($l0 + 4294967248) & 0xFFFFFFFF) & 255) < 10))) { goto B26; }
if ((((((($l0 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26))) { goto B26; }
$l1 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l3 = ((int)(($l0 === 92))) & ((int)((($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))));
$l12 = $l2 & 255;
if ((($l12 === 0))) { goto B39; }
$l11 = 2;
if (($l3)) { goto B26; }
$l2 = (($l0 === $l12)) ? 0 : $l2;
continue 2;
B39:
if ((($l3 === 0))) { goto B49; }
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2));
$l2 = 0;
continue 1;
B49:
$l2 = $l0;
$t10 = ($l0 + 4294967262) & 0xFFFFFFFF;
if ($t10 === 0) { continue 2; } elseif ($t10 === 1) { goto B58; } elseif ($t10 === 2) { goto B58; } elseif ($t10 === 3) { goto B58; } elseif ($t10 === 4) { goto B58; } elseif ($t10 === 5) { continue 2; } elseif ($t10 === 6) { goto B61; } elseif ($t10 === 7) { goto B60; } else { goto B59; }
B61:
$l0 = ($l9 + 1) & 0xFFFFFFFF;
if (((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < ($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9)))) { goto B23; }
$l9 = $l0;
continue 3;
B60:
if (((($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) < namespace\__s32(1)))) { goto B57; }
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
continue 3;
B59:
if ((($l0 === 91))) { goto B18; }
B58:
if ((($l0 !== 93))) { goto B57; }
if (((($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) > namespace\__s32(0)))) { goto B19; }
B57:
$l2 = 0;
if (($l9 | $l10)) { continue 2; }
if ((($l7 === 0))) { goto B87; }
$l9 = 0;
$l10 = 0;
$l2 = 0;
if ((($l0 > 32))) { continue 2; }
$l10 = 0;
$l2 = 0;
if (((((((namespace\__shru64(4294981120, $l0)) & 0xFFFFFFFF)) & 1) === 0))) { continue 2; }
goto B27;
B87:
$l9 = 0;
$l10 = 0;
$l2 = 0;
if ((($l0 !== $l8))) { continue 2; }
B27:
$s0 = $l4;
return $s0;
B26:
$l4 = (\is_int($v64 = $l4 + $l11) ? $v64 : namespace\__add64($l4, $l11));
continue 1;
}
B23:
break;
}
namespace\f45(1875870227, 129);
namespace\__trap();
B19:
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
continue 1;
B18:
$l0 = ($l10 + 1) & 0xFFFFFFFF;
if (((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < ($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10)))) { goto B122; }
$l10 = $l0;
continue 1;
B122:
break;
}
namespace\f45(1875870227, 151);
namespace\__trap();
}
}
