<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2397 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (((((int)(($l1 === 0))) === 0))) { goto B7; }
$l0 = 0;
goto B6;
B7:
F670::run($l2, $l0);
$l1 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 40, $l1);
$l3 = (namespace\__loadI64($l2 + 8));
namespace\__storeI64($l2 + 32, $l3);
namespace\__storeI32($l2 + 28, (namespace\__loadI32($l2 + 4)));
$l0 = (namespace\__loadI32($l2));
namespace\__storeI32($l2 + 24, $l0);
$l4 = (int)(($l1 < -6917529027641081856));
if ((((($l4) ? (((($l1 >> 56) & 255)) & 31) : $l3) !== 9))) { goto B26; }
if (((namespace\f21(($l4) ? (($l2 + 24) & 0xFFFFFFFF) : $l0, 1059156, 9)))) { goto B26; }
$l0 = 1;
if ((($l1 >= 1))) { goto B25; }
goto B6;
B26:
$l0 = 1;
if (((((namespace\f341(($l2 + 24) & 0xFFFFFFFF, 1235184)) & 1) === 0))) { goto B39; }
if ((($l1 >= 1))) { goto B25; }
goto B6;
B39:
if (((((namespace\f341(($l2 + 24) & 0xFFFFFFFF, 1235400)) & 1) === 0))) { goto B47; }
$l0 = 1;
if ((($l1 >= 1))) { goto B25; }
goto B6;
B47:
$l0 = 1;
if (((((namespace\f341(($l2 + 24) & 0xFFFFFFFF, 1235376)) & 1) === 0))) { goto B57; }
if ((($l1 >= 1))) { goto B25; }
goto B6;
B57:
if (((((namespace\f341(($l2 + 24) & 0xFFFFFFFF, 1235280)) & 1) === 0))) { goto B65; }
$l0 = 1;
if ((($l1 >= 1))) { goto B25; }
goto B6;
B65:
$l0 = (namespace\f341(($l2 + 24) & 0xFFFFFFFF, 1235448));
if ((($l1 < 1))) { goto B6; }
B25:
namespace\f64(($l2 + 24) & 0xFFFFFFFF);
B6:
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return $l0;
}
}
