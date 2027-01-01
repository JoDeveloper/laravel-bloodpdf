<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1495 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
if ((($l1 !== 0))) { goto B11; }
$l8 = 0;
$l9 = 0;
if (($l2 & 1)) { goto B10; }
goto B9;
B11:
$l8 = ((namespace\f267($l1, 1, 1341242635)) & 0xFFFFFFFF);
if (((($l2 & 1) === 0))) { goto B9; }
$l9 = ((namespace\f267($l1, 1, 1341242635)) & 0xFFFFFFFF);
B10:
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 !== $l6))) { goto B30; }
$l10 = $l1;
$l2 = $l9;
$l5 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B39; }
if (((((int)(($l4 === 0))) === 0))) { goto B38; }
namespace\f48(670621317, 47);
namespace\__trap();
B39:
if ((($l1 === 0))) { goto B9; }
namespace\f85($l9);
goto B9;
B38:
if ((((namespace\__loadI328U($l3)) !== 1))) { goto B52; }
if (((namespace\__loadI328U($l2)))) { goto B52; }
namespace\__storeI328($l5, 1);
B52:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B30:
$l11 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l2 = ($l5 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64($l2 + 16));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 !== $l10))) { goto B76; }
$l10 = $l11;
continue 2;
B76:
$l13 = (namespace\__loadI64($l2 + 8));
$l14 = (\is_int($v64 = $l13 + $l10) ? $v64 : namespace\__add64($l13, $l10));
if (((($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B82; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B88; }
namespace\__storeI328((($l9 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1);
B88:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
B82:
break;
}
break;
}
namespace\f45(670621317, 24);
namespace\__trap();
B9:
$l14 = 0;
$l10 = $l1;
$l2 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B106; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$t19 = namespace\__loadI648U($l2);
$l14 = namespace\__add64($l14, ($t19 ^ 1));
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
B106:
namespace\__storeI64($l0 + 24, $l14);
namespace\__store24($l0, $l1, $l1, $l8);
namespace\__storeF64($l0 + 32, (((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? ($l7 * (namespace\__u64tof(((\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1)))))) : (0.0));
}
}
