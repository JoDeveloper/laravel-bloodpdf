<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1261 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
$l7 = 0;
$l8 = 0;
$l7 = 0;
$l8 = 0;
$l1 = $l1 & 255;
if ((($l1 === ($l5 & 255)))) { goto B4; }
$l8 = 500000;
$t1 = ($l1 + 4294967295) & 0xFFFFFFFF;
if ($t1 === 0) { goto B11; } elseif ($t1 === 1) { goto B10; } else { goto B4; }
B11:
if (((($l5 & 255) === 2))) { goto B9; }
goto B4;
B10:
if (((($l5 & 255) !== 1))) { goto B4; }
B9:
$l8 = 50000;
B4:
$l1 = $l4 & 65535;
$l5 = $l3 & 65535;
$l4 = (($l1 > $l5)) ? $l1 : $l5;
$l1 = $l0 & 65535;
$l5 = (int)(($l1 < $l5));
if (($l5)) { goto B28; }
if ((($l1 <= $l4))) { goto B27; }
B28:
$l5 = ($l5) ? $l3 : $l4;
$l3 = $l5 & 65535;
if ((($l3 === $l1))) { goto B27; }
if (((((($l0 + 4294966896) & 0xFFFFFFFF) & 65535) > 100))) { goto B41; }
if (((($l5 & 65535) <= ($l0 & 65535)))) { goto B44; }
if (((($l5 & 65535) <= 500))) { goto B40; }
B44:
if (((($l5 & 65535) >= ($l0 & 65535)))) { goto B50; }
$l7 = ((($l1 - $l3) & 0xFFFFFFFF) + 1000) & 0xFFFFFFFF;
goto B27;
B50:
$l7 = ((($l3 - $l1) & 0xFFFFFFFF) + 2000) & 0xFFFFFFFF;
goto B27;
B41:
if (((($l0 & 65535) > 399))) { goto B59; }
if (((($l5 & 65535) >= ($l0 & 65535)))) { goto B62; }
$l7 = ($l1 - $l3) & 0xFFFFFFFF;
goto B27;
B62:
$l7 = ((($l3 - $l1) & 0xFFFFFFFF) + 1000) & 0xFFFFFFFF;
goto B27;
B59:
if (((($l5 & 65535) > ($l0 & 65535)))) { goto B40; }
$l7 = ((($l1 - $l3) & 0xFFFFFFFF) + 1000) & 0xFFFFFFFF;
goto B27;
B40:
$l7 = ($l3 - $l1) & 0xFFFFFFFF;
B27:
$l5 = namespace\__sat_u32(((\abs(($l2 - $l6))) * (10.0)));
return ((($l8 + (namespace\__mul32(((($l5 < 3999)) ? $l5 : 3999), 1000000))) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF;
}
}
