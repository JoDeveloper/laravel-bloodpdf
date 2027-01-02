<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F951 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l10 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = ($l0 + 3024) & 0xFFFFFFFF;
$l12 = (namespace\__loadF64($l8));
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = ($l2 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32($l0 + 736));
$l16 = (namespace\__loadI32($l0 + 728));
$l17 = (namespace\__loadI32($l0 + 2424));
$l18 = (namespace\__loadI64($l0 + 2432));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l13))) { goto B28; }
$l19 = 0;
$l20 = (namespace\__loadI32($l14));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B34; }
$l19 = (namespace\__loadI32((($l17 + (($l20 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B34:
if ((($l19 >= $l15))) { goto B16; }
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$t10 = namespace\__loadI328U((($l16 + ((($l19 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3118);
if ((($l4 ^ $t10) & 1)) { continue 1; }
break;
}
F567::run(($l10 + 32) & 0xFFFFFFFF, $l0, $l1, $l20, $l5, $l6, $l7, 0, 0.0);
$t12 = namespace\__loadI32($l10 + 120);
F537::run($l10, $t12, $l11);
$t13 = namespace\__loadF64($l10 + 24);
$t14 = namespace\__loadF64($l10 + 32);
$t15 = namespace\__loadF64($l10);
$l12 = $l12 + $t15;
$t16 = namespace\__loadF64($l10 + 40);
F580::run($l0, ($l10 + 32) & 0xFFFFFFFF, $t13 - $t14, $l12 - $t16);
$t17 = namespace\__loadF64($l10 + 56);
$t18 = namespace\__loadF64($l10 + 16);
$l12 = ($l12 + $t17) + $t18;
namespace\__storeF64($l8, $l12);
namespace\f145($l9, ($l10 + 32) & 0xFFFFFFFF);
continue 1;
B28:
break;
}
$__bloodpdfEngineG0 = ($l10 + 144) & 0xFFFFFFFF;
return;
B16:
namespace\f48(462251211, 15);
namespace\__trap();
}
}
