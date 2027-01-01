<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2759 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0.0;
$l4 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (((((int)(($l1 < ($l0 * (0.4375))))) === 0))) { goto B8; }
if (((((int)(($l1 < ($l0 * (3.725290298461914E-9))))) === 0))) { goto B11; }
$l3 = namespace\__fdiv($l1, $l0);
goto B6;
B11:
$l4 = namespace\__fdiv((1.0), $l0);
$l3 = $l1 * $l4;
F2763::run($l2, $l3, $l0);
$t2 = namespace\__loadF64($l2);
$t3 = namespace\__loadF64($l2 + 8);
$l0 = ((1.0) - ($l3 * $l3)) * ($l4 * (($l1 - $t2) - $t3));
$l1 = 0.0;
goto B7;
B8:
if ((($l1 < ($l0 * (1.1875))))) { goto B28; }
if (((((int)(($l1 < ($l0 * (2.4375))))) === 0))) { goto B27; }
$l3 = namespace\__fdiv((($l1 - $l0) + ($l0 * (-0.5))), ($l0 + ($l1 * (1.5))));
$l0 = 1.3903311031230998E-17;
$l1 = 0.982793723247329;
goto B7;
B28:
if ((($l1 < ($l0 * (0.6875))))) { goto B26; }
$l3 = namespace\__fdiv(($l1 - $l0), ($l0 + $l1));
$l0 = 3.061616997868383E-17;
$l1 = 0.7853981633974483;
goto B7;
B27:
$l3 = 1.5707963267948966;
if ((($l1 >= ($l0 * (7.378697629483821E+19))))) { goto B6; }
$l3 = namespace\__fdiv((-$l0), $l1);
$l0 = 6.123233995736766E-17;
$l1 = 1.5707963267948966;
goto B7;
B26:
$l3 = namespace\__fdiv((($l1 + $l1) - $l0), (($l0 + $l0) + $l1));
$l0 = 2.2698777452961687E-17;
$l1 = 0.4636476090008061;
B7:
$l3 = (F2764::run($l3, $l1, $l0));
B6:
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
}
}
