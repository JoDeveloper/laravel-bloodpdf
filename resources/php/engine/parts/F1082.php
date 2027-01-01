<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1082 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
namespace\f65(($l1 + 24) & 0xFFFFFFFF, $l0);
$l2 = (namespace\__loadI64($l1 + 40));
namespace\__storeI64($l1 + 88, $l2);
namespace\__storeI64($l1 + 80, (namespace\__loadI64($l1 + 32)));
namespace\__storeI64($l1 + 72, (namespace\__loadI64($l1 + 24)));
F670::run($l1, ($l1 + 72) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l1 + 64, $l3);
$l4 = (namespace\__loadI64($l1 + 8));
namespace\__storeI64($l1 + 56, $l4);
namespace\__storeI32($l1 + 52, (namespace\__loadI32($l1 + 4)));
$l0 = (namespace\__loadI32($l1));
namespace\__storeI32($l1 + 48, $l0);
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
if ((((4 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B32; }
$t8 = ($l4 & 0xFFFFFFFF);
if ($t8 === 0) { goto B31; } elseif ($t8 === 1) { goto B32; } elseif ($t8 === 2) { goto B32; } elseif ($t8 === 3) { goto B32; } elseif ($t8 === 4) { goto B36; } else { goto B31; }
B36:
if ((((namespace\__loadI32(((($l3 < -6917529027641081856)) ? (($l1 + 48) & 0xFFFFFFFF) : $l0))) !== 1869903201))) { goto B32; }
if ((($l3 >= 1))) { goto B30; }
goto B29;
B32:
if (((((namespace\f66(($l1 + 48) & 0xFFFFFFFF, 1233408)) & 1) === 0))) { goto B47; }
if ((($l3 >= 1))) { goto B30; }
goto B29;
B47:
$l0 = (namespace\f887(($l1 + 48) & 0xFFFFFFFF, 1233456));
if ((($l3 < 1))) { goto B57; }
namespace\f64(($l1 + 48) & 0xFFFFFFFF);
B57:
if (($l0 & 1)) { goto B29; }
if (((((F1027::run(($l1 + 72) & 0xFFFFFFFF)) & 255) === 0))) { goto B28; }
$l0 = 0;
if ((($l2 < 1))) { goto B27; }
namespace\f64(($l1 + 72) & 0xFFFFFFFF);
goto B27;
B31:
if ((($l3 < 1))) { goto B29; }
B30:
namespace\f64(($l1 + 48) & 0xFFFFFFFF);
B29:
$l0 = 0;
if ((($l2 < 1))) { goto B27; }
namespace\f64(($l1 + 72) & 0xFFFFFFFF);
goto B27;
B28:
if (((namespace\f341(($l1 + 72) & 0xFFFFFFFF, 1244232)) & 1)) { goto B84; }
$l0 = (namespace\f341(($l1 + 72) & 0xFFFFFFFF, 1233432));
if ((((namespace\__loadI64($l1 + 88)) < 1))) { goto B90; }
namespace\f64(($l1 + 72) & 0xFFFFFFFF);
B90:
$l0 = $l0 ^ 1;
goto B27;
B84:
$l0 = 0;
if ((((namespace\__loadI64($l1 + 88)) < 1))) { goto B27; }
namespace\f64(($l1 + 72) & 0xFFFFFFFF);
B27:
$__bloodpdfEngineG0 = ($l1 + 96) & 0xFFFFFFFF;
return $l0;
}
}
