<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1597 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l14 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
if (((($l11 & 1) === 0))) { goto B17; }
$l15 = $l4;
goto B16;
B17:
$l16 = ((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l3;
$l15 = ((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l4;
$l11 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l4))) { goto B31; }
if ((($l16 === $l4))) { goto B30; }
if ((((namespace\__loadI32($l11)) === 32))) { goto B29; }
$l15 = $l4;
B31:
$l4 = ((($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l15 : $l5;
$l11 = ((((((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B45; }
$l5 = $l4;
goto B16;
B45:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B26; }
$l17 = (namespace\__loadI32($l11));
$l11 = ($l11 + 4294967292) & 0xFFFFFFFF;
if ((($l17 === 32))) { continue 1; }
break;
}
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
goto B16;
B30:
namespace\f48(1786211179, 16);
namespace\__trap();
B29:
$l11 = ($l11 + 4) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B26:
namespace\f48(1786211179, 36);
namespace\__trap();
B16:
$l18 = 0.0;
$l19 = (namespace\__loadF64($l8 + 2824));
$t10 = namespace\__loadI328U($l8 + 3102);
$l20 = ((int)(($l19 == (0.0)))) & ((int)(($t10 !== 1)));
$l21 = ((($l3 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : $l3;
$l16 = ((($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l15;
$l22 = (namespace\__loadI328U($l8 + 3103));
$l23 = (namespace\__loadF64($l8 + 2832));
$l24 = 0;
$l4 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l4))) { goto B96; }
if ((($l21 === $l4))) { goto B92; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l17 = (namespace\__loadI32($l11));
$l11 = ($l11 + 4) & 0xFFFFFFFF;
if (((F82::run($l17)) & 1)) { continue 1; }
break;
}
if ((($l24 === 0))) { goto B112; }
$t19 = F95::run($l0, $l1, $l24, $l17, $l6, $l20, $l22);
$l18 = $l18 + $t19;
B112:
$t20 = F1305::run($l0, $l1, $l17, $l6, $l20, $l22);
$l18 = $l18 + ($l19 + $t20);
$l18 = (($l17 === 32)) ? ($l23 + $l18) : $l18;
$l24 = $l17;
continue 1;
B96:
break;
}
if (((($l12 & 1) === 0))) { goto B126; }
$t22 = F1305::run($l0, $l1, 45, $l6, $l20, $l22);
$l18 = $l18 + ($l19 + $t22);
B126:
if (((((int)(($l7 > (0.0)))) === 0))) { goto B132; }
if (((((namespace\__loadI328U($l8 + 3052)) & 255) !== 3))) { goto B132; }
if (($l9 & 1)) { goto B132; }
if (($l10 & 1)) { goto B132; }
$l4 = (\is_int($v64 = $l16 - $l15) ? $v64 : namespace\__sub64($l16, $l15));
$l3 = (\is_int($v64 = $l21 - $l15) ? $v64 : namespace\__sub64($l21, $l15));
$l11 = ($l2 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B146; }
if ((($l3 === 0))) { goto B91; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$t30 = namespace\__loadI32($l11);
$l25 = namespace\__add64($l25, (((int)(($t30 === 32)))));
$l11 = ($l11 + 4) & 0xFFFFFFFF;
continue 1;
}
B146:
if (((((int)(($l7 > $l18))) === 0))) { goto B132; }
if ((($l25 === 0))) { goto B132; }
$l6 = $l6 * (3.0);
$t33 = $l7 - $l18;
$l7 = namespace\__u64tof($l25);
$l19 = namespace\__fdiv($t33, $l7);
$l6 = (($l19 > $l6)) ? $l6 : $l19;
$l23 = $l23 + $l6;
$l18 = $l18 + ($l6 * $l7);
B132:
$l4 = (\is_int($v64 = $l5 - $l15) ? $v64 : namespace\__sub64($l5, $l15));
if (((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B90; }
if ((($l4 <= -1))) { goto B89; }
namespace\f97(($l14 + 24) & 0xFFFFFFFF, ($l4 << (1 & 63)) | 1);
$l4 = (\is_int($v64 = $l16 - $l15) ? $v64 : namespace\__sub64($l16, $l15));
$l3 = (\is_int($v64 = $l21 - $l15) ? $v64 : namespace\__sub64($l21, $l15));
$l11 = ($l2 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B182; }
if ((($l3 === 0))) { goto B88; }
$l17 = (namespace\__loadI32($l11));
if ((($l17 === 173))) { goto B189; }
if ((($l17 === 8203))) { goto B189; }
if ((($l17 === 8288))) { goto B189; }
F1033::run(($l14 + 24) & 0xFFFFFFFF, (($l17 < 1114112)) ? ((((($l17 + 4294909952) & 0xFFFFFFFF) < 4294965248)) ? $l17 : 65533) : 65533);
B189:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l11 = ($l11 + 4) & 0xFFFFFFFF;
continue 1;
}
B182:
if (((($l12 & 1) === 0))) { goto B206; }
namespace\f99(($l14 + 24) & 0xFFFFFFFF, 45);
B206:
F265::run($l14, ($l14 + 24) & 0xFFFFFFFF);
$l17 = (namespace\__loadI32($l14));
$l4 = (namespace\__loadI64($l14 + 8));
$l3 = (namespace\__loadI64($l14 + 16));
$l11 = (namespace\f74($l13, 48, 3572422359));
namespace\__storeI328($l11 + 41, $l10 & 1);
namespace\__storeI328($l11 + 40, $l9 & 1);
namespace\__storeF64($l11 + 32, $l23);
namespace\__storeF64($l11 + 24, $l18);
namespace\__store24($l11, $l3, $l4, $l17);
$__bloodpdfEngineG0 = ($l14 + 48) & 0xFFFFFFFF;
return;
B92:
namespace\f48(1296537348, 13);
namespace\__trap();
B91:
namespace\f48(1713374520, 8);
namespace\__trap();
B90:
namespace\f45(271339688, 4);
namespace\__trap();
B89:
namespace\f45(271339688, 3);
namespace\__trap();
B88:
namespace\f48(271339688, 14);
namespace\__trap();
}
}
