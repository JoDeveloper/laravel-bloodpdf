<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2269 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l0 + 8));
if ((($l5 === 0))) { goto B11; }
$l6 = (namespace\__loadI32($l0));
$l7 = ($l6 + 424) & 0xFFFFFFFF;
$l8 = 1.0E+18;
$l9 = -1.0E+18;
$l10 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B22; }
$l11 = (namespace\__loadF64((($l7 + 4294967280) & 0xFFFFFFFF)));
$l8 = (($l11 < $l8)) ? $l11 : $l8;
$t5 = namespace\__loadF64($l7);
$l11 = $l11 + $t5;
$l9 = (($l11 > $l9)) ? $l11 : $l9;
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l7 = ($l7 + 464) & 0xFFFFFFFF;
continue 1;
}
B22:
$l11 = 0.0;
$t7 = (namespace\f63(1245056, $l1));
if ($t7 === 0) { goto B41; } elseif ($t7 === 1) { goto B40; } else { goto B39; }
B41:
$l11 = $l2 + (($l9 + $l8) * (-0.5));
goto B39;
B40:
$l11 = $l2 - $l9;
B39:
$l10 = $l5;
$l7 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B53; }
namespace\__copy($__bloodpdfEngineM, $l4, $l7, 464);
F1635::run($l4);
$t9 = namespace\__loadF64($l4 + 408);
namespace\__storeF64($l4 + 408, $l11 + $t9);
$t10 = namespace\__loadF64($l4 + 216);
$t11 = namespace\__loadF64($l4 + 400);
namespace\__storeF64($l4 + 216, $t10 + ($l11 * $t11));
$t12 = namespace\f69($l3, 464, 3296430151);
namespace\__copy($__bloodpdfEngineM, $t12, $l4, 464);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l7 = ($l7 + 464) & 0xFFFFFFFF;
continue 1;
}
B53:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B72; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
F1636::run($l6);
$l6 = ($l6 + 464) & 0xFFFFFFFF;
continue 1;
}
B72:
namespace\__storeI64($l0 + 8, 0);
B11:
$__bloodpdfEngineG0 = ($l4 + 464) & 0xFFFFFFFF;
}
}
