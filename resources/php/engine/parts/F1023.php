<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1023 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 24) & 0xFFFFFFFF, $l0);
$l3 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 64, $l3);
namespace\__storeI64($l2 + 56, (namespace\__loadI64($l2 + 32)));
namespace\__storeI64($l2 + 48, (namespace\__loadI64($l2 + 24)));
F670::run($l2, ($l2 + 48) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 88, $l4);
namespace\__storeI64($l2 + 80, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l2 + 72, (namespace\__loadI64($l2)));
if ((($l3 < 1))) { goto B22; }
namespace\f64(($l2 + 48) & 0xFFFFFFFF);
B22:
$t8 = (namespace\f63(1219808, ($l2 + 72) & 0xFFFFFFFF));
if ($t8 === 0) { goto B31; } elseif ($t8 === 1) { goto B30; } elseif ($t8 === 2) { goto B29; } elseif ($t8 === 3) { goto B28; } else { goto B32; }
B32:
$l3 = (F1027::run(($l2 + 72) & 0xFFFFFFFF));
if ((($l4 < 1))) { goto B39; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
B39:
if (((($l3 & 255) !== 1))) { goto B27; }
$l1 = 100;
$l0 = (((($l3 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < namespace\__s32(100)))) { goto B27; }
$l1 = (((3869765533695 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? 900 : $l0;
goto B27;
B31:
$l1 = 400;
if ((($l4 < 1))) { goto B27; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
goto B27;
B30:
$l1 = 700;
if ((($l4 < 1))) { goto B27; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
goto B27;
B29:
if ((($l4 < 1))) { goto B65; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
B65:
$l1 = $l1 & 65535;
$l1 = (($l1 < 350)) ? 400 : ((($l1 < 550)) ? 700 : 900);
goto B27;
B28:
if ((($l4 < 1))) { goto B74; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
B74:
$l1 = $l1 & 65535;
$l1 = (($l1 < 550)) ? 100 : ((($l1 < 750)) ? 400 : 700);
B27:
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
return $l1;
}
}
