<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2275 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F2584::run(($l5 + 32) & 0xFFFFFFFF, $l1);
$l6 = (namespace\__loadI64($l5 + 40));
$l1 = (namespace\__loadI64($l5 + 32));
if ((($l2 !== 1))) { goto B18; }
$l2 = 0;
if ((($l1 === 0))) { goto B16; }
$l7 = ($l1 & 0xFFFFFFFF);
$t4 = namespace\__loadI64($l7);
$l8 = $l6 << (16 & 63);
$l9 = $l8 | 1;
if ((($t4 !== $l9))) { goto B24; }
if ((((namespace\__loadI64((($l7 + 56) & 0xFFFFFFFF))) !== 4777280506600573010))) { goto B24; }
$l10 = (namespace\__loadI64((($l7 + 8) & 0xFFFFFFFF)));
if ((($l10 === 0))) { goto B16; }
$l11 = 0;
$t10 = namespace\__loadI64((($l7 + 16) & 0xFFFFFFFF));
$t11 = namespace\__loadI64((($l7 + 24) & 0xFFFFFFFF));
$t12 = namespace\__loadI64((($l7 + 32) & 0xFFFFFFFF));
$t13 = namespace\__loadI64((($l7 + 48) & 0xFFFFFFFF));
if (((((((($t10 ^ 312) | ($l10 & 31)) | ($t11 ^ $l3)) | ($t12 ^ $l4)) | ($t13 ^ 8)) !== 0))) { goto B15; }
$l2 = (namespace\__loadI64($l7));
namespace\__storeI64($l7, (($l2 === $l9)) ? ($l8 | 3) : $l2);
if ((($l2 !== $l9))) { goto B24; }
$l2 = $l10;
$l11 = $l1;
if (((F2583::run($l10, $l6)) & 1)) { goto B15; }
namespace\__storeI64($l7, $l9);
$l2 = 0;
goto B16;
B24:
F2588::run($l5, $l1, $l6, 1, $l3, $l4);
$l2 = (namespace\__loadI64($l5));
goto B17;
B18:
$l2 = 0;
$l11 = 0;
if ((($l1 === 0))) { goto B15; }
F2588::run(($l5 + 16) & 0xFFFFFFFF, $l1, $l6, 2, $l3, $l4);
$l2 = (namespace\__loadI64($l5 + 16));
B17:
$l11 = $l1;
goto B15;
B16:
$l11 = 0;
B15:
namespace\__storeI64($l0, $l2);
namespace\__storeI64($l0 + 8, $l11);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
