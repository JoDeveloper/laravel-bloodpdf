<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2511 {
public static function run($l0) {
$l2 = 0;
$l1 = 1;
if (((F1590::run($l0)) & 1)) { goto B3; }
$l2 = (namespace\__loadI328U((($l0 + 1392) & 0xFFFFFFFF)));
if ((($l2 === 2))) { goto B3; }
if ((($l2 !== 3))) { goto B11; }
if ((((namespace\__loadF64((($l0 + 1384) & 0xFFFFFFFF))) != (0.0)))) { goto B3; }
B11:
$l2 = (namespace\__loadI328U((($l0 + 1440) & 0xFFFFFFFF)));
if ((($l2 === 2))) { goto B3; }
if ((($l2 !== 3))) { goto B22; }
if ((((namespace\__loadF64((($l0 + 1432) & 0xFFFFFFFF))) != (0.0)))) { goto B3; }
B22:
if (((namespace\__loadI328U($l0 + 336)))) { goto B3; }
if ((((namespace\__loadI64((($l0 + 1336) & 0xFFFFFFFF))) !== 0))) { goto B3; }
if (((((namespace\__loadI328U($l0 + 3060)) & 6) !== 2))) { goto B35; }
if (($l2)) { goto B3; }
B35:
$l1 = (int)((((namespace\__loadI328U($l0 + 3059)) & 28) === 4));
B3:
return $l1;
}
}
