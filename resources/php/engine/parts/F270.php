<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F270 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l8 = (\is_int($v64 = $l3 + 4) ? $v64 : namespace\__add64($l3, 4));
if (((($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B9; }
$l9 = 0;
$l10 = 65535;
if (((($l4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B15; }
if (((($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B15; }
$l11 = (namespace\f256($l1, $l2, $l3));
$l10 = 65535;
$l12 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
$l13 = (namespace\f256($l1, $l2, $l12));
if (((($l13 & 65535) === 0))) { goto B15; }
$l14 = $l13 & 65535;
$l10 = 65535;
$t6 = (($l11 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t6 === 0) { goto B31; } elseif ($t6 === 1) { goto B30; } else { goto B15; }
B31:
$l15 = $l14 << (1 & 63);
$l3 = (\is_int($v64 = $l15 + $l8) ? $v64 : namespace\__add64($l15, $l8));
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B15; }
if (((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B15; }
$l10 = (namespace\f256($l1, $l2, $l8));
$l9 = (namespace\f256($l1, $l2, (\is_int($v64 = $l12 + $l15) ? $v64 : namespace\__add64($l12, $l15))));
if ((($l5 === 0))) { goto B15; }
if ((($l7 === 0))) { goto B15; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B15; }
$l11 = (namespace\f256($l1, $l2, $l8));
if ((!namespace\__ltu64(($l11 & 65535), $l7))) { goto B53; }
$l11 = ($l6 + ((($l11 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI64($l11, (namespace\__loadI64($l11)) | $l5);
B53:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l8 = (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2));
continue 1;
}
B30:
$l15 = (\is_int($v64 = $l14 * 6) ? $v64 : namespace\__mul64($l14, 6));
$l12 = (\is_int($v64 = $l15 + $l8) ? $v64 : namespace\__add64($l15, $l8));
if (((($l4 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B15; }
if (((($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B15; }
$l10 = (namespace\f256($l1, $l2, $l8));
$l9 = (namespace\f256($l1, $l2, (\is_int($v64 = $l3 + $l15) ? $v64 : namespace\__add64($l3, $l15))));
if ((($l5 === 0))) { goto B15; }
if ((($l7 === 0))) { goto B15; }
$l15 = (\is_int($v64 = $l3 + 6) ? $v64 : namespace\__add64($l3, 6));
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l14))) { goto B15; }
$l3 = (\is_int($v64 = $l4 * 6) ? $v64 : namespace\__mul64($l4, 6));
$l11 = (namespace\f256($l1, $l2, (\is_int($v64 = $l3 + $l8) ? $v64 : namespace\__add64($l3, $l8))));
$l3 = (namespace\f256($l1, $l2, (\is_int($v64 = $l3 + $l15) ? $v64 : namespace\__add64($l3, $l15)))) & 65535;
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1))) : $l7;
$l12 = namespace\__sub64($l3, ($l11 & 65535));
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? 0 : $l12;
$l11 = ($l6 + ((($l11 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B96; }
namespace\__storeI64($l11, (namespace\__loadI64($l11)) | $l5);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l11 = ($l11 + 8) & 0xFFFFFFFF;
continue 1;
}
B96:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B15:
namespace\__storeI3216($l0 + 2, $l9);
namespace\__storeI3216($l0, $l10);
return;
B9:
namespace\f45(1261920036, 4);
namespace\__trap();
}
}
