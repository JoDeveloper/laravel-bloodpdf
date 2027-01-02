<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F360 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l12 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
F422::run(($l12 + 152) & 0xFFFFFFFF, $l9, $l10);
$l13 = 0;
$l14 = (namespace\__loadI64($l9 + 32));
if ((($l14 === 0))) { goto B13; }
F316::run(($l12 + 88) & 0xFFFFFFFF, $l9, $l10, 0, 1245920);
$l15 = (namespace\__loadF64($l12 + 88));
$l13 = 1;
F316::run(($l12 + 72) & 0xFFFFFFFF, $l9, $l10, 1, 1245920);
if ((((\abs(((namespace\__loadF64($l12 + 72)) - $l15))) > (0.5)))) { goto B13; }
F316::run(($l12 + 56) & 0xFFFFFFFF, $l9, $l10, 2, 1245920);
if ((((\abs(((namespace\__loadF64($l12 + 56)) - $l15))) > (0.5)))) { goto B13; }
$l16 = 680;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l14 === 0))) === 0))) { goto B33; }
$l13 = 0;
goto B13;
B33:
$l17 = ((namespace\__loadI32($l9 + 24)) + $l16) & 0xFFFFFFFF;
$l18 = (namespace\__loadI64($l17));
$t10 = namespace\__loadI64((($l17 + 4294967288) & 0xFFFFFFFF));
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t10) === 0))) { goto B39; }
$l13 = 1;
$l17 = ($l17 + 4294967280) & 0xFFFFFFFF;
F316::run(($l12 + 40) & 0xFFFFFFFF, $l9, $l10, 1, $l17);
if ((((\abs(((namespace\__loadF64($l12 + 40)) - $l15))) > (0.5)))) { goto B13; }
F316::run(($l12 + 24) & 0xFFFFFFFF, $l9, $l10, 2, $l17);
if ((((\abs(((namespace\__loadF64($l12 + 24)) - $l15))) > (0.5)))) { goto B13; }
B39:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l16 = ($l16 + 920) & 0xFFFFFFFF;
continue 1;
}
B13:
$l15 = (F240::run($l9, $l10));
F241::run(($l12 + 8) & 0xFFFFFFFF, $l9, $l10, 0, 1245920);
namespace\__storeI328($l12 + 128, 1);
namespace\__storeI64($l12 + 104, 0);
namespace\__storeI64($l12 + 112, 0);
namespace\__storeI64($l12 + 120, 0);
namespace\__storeF64($l12 + 144, (namespace\__loadF64($l12 + 16)));
namespace\__storeF64($l12 + 136, (namespace\__loadF64($l12 + 8)));
$t19 = namespace\__loadF64($l10 + 288);
F423::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, ($l12 + 128) & 0xFFFFFFFF, ($l12 + 152) & 0xFFFFFFFF, 0, $t19, $l13, $l15, $l11, 0, 0, ($l10 + 168) & 0xFFFFFFFF, ($l12 + 104) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l12 + 176) & 0xFFFFFFFF;
}
}
