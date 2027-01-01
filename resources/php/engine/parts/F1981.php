<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1981 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F1984::run(($l4 + 88) & 0xFFFFFFFF, $l1);
namespace\__copy($__bloodpdfEngineM, ($l4 + 24) & 0xFFFFFFFF, ($l4 + 88) & 0xFFFFFFFF, 40);
F1985::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 88) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4 + 24)) === 0))) { goto B12; }
$l5 = (namespace\__loadI64($l4 + 104));
$l6 = 0;
namespace\__storeI64($l4 + 104, 0);
namespace\__storeI64($l4 + 64, $l5);
$l5 = (namespace\__loadI64($l4 + 112));
namespace\__storeI64($l4 + 112, 0);
namespace\__storeI64($l4 + 72, $l5);
$l5 = (namespace\__loadI64($l4 + 120));
namespace\__storeI64($l4 + 120, 0);
namespace\__storeI64($l4 + 80, $l5);
if (((((int)(((namespace\__loadF64($l4 + 96)) < (0.0)))) === 0))) { goto B29; }
if ((((namespace\__loadI64($l4 + 80)) < 1))) { goto B11; }
namespace\f64(($l4 + 64) & 0xFFFFFFFF);
goto B11;
B29:
$l6 = (namespace\__loadI64($l4 + 80));
$t10 = namespace\__loadI64($l4 + 72);
if (((((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t10) === 0))) { goto B40; }
$l7 = (namespace\f386(1227384, ($l4 + 64) & 0xFFFFFFFF));
if ((($l6 < 1))) { goto B48; }
namespace\f64(($l4 + 64) & 0xFFFFFFFF);
B48:
$l6 = 0;
$l5 = 0;
if (($l7 & 1)) { goto B39; }
goto B10;
B40:
if ((($l6 < 1))) { goto B39; }
namespace\f64(($l4 + 64) & 0xFFFFFFFF);
B39:
F1986::run(($l4 + 8) & 0xFFFFFFFF, $l1, 0.0, $l2, $l3);
$t16 = namespace\__loadF64($l4 + 16);
$l5 = (((namespace\__loadI64($l4 + 8)) === 0)) ? 0 : (\unpack('q', \pack('e', ($t16 * (0.75))))[1]);
$l6 = 1;
goto B10;
B12:
$l6 = 0;
if ((((namespace\__loadI328U($l4 + 88)) !== 1))) { goto B11; }
F1987::run(($l4 + 88) & 0xFFFFFFFF);
B11:
$l5 = 0;
B10:
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
}
}
