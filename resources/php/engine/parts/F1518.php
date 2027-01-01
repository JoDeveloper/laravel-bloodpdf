<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1518 {
public static function run($l0) {
$l1 = 1;
$l2 = (namespace\__loadI328U((($l0 + 1488) & 0xFFFFFFFF)));
if ((($l2 === 2))) { goto B2; }
if ((($l2 !== 3))) { goto B7; }
if ((((namespace\__loadF64((($l0 + 1480) & 0xFFFFFFFF))) != (0.0)))) { goto B2; }
B7:
$l2 = (namespace\__loadI328U((($l0 + 1560) & 0xFFFFFFFF)));
if ((($l2 === 2))) { goto B2; }
if ((($l2 !== 3))) { goto B18; }
if ((((namespace\__loadF64((($l0 + 1552) & 0xFFFFFFFF))) != (0.0)))) { goto B2; }
B18:
$l2 = (namespace\__loadI328U((($l0 + 1584) & 0xFFFFFFFF)));
if ((($l2 === 2))) { goto B2; }
$t12 = namespace\__loadF64((($l0 + 1576) & 0xFFFFFFFF));
$l1 = ((int)(($l2 === 3))) & ((int)(($t12 != (0.0))));
B2:
return $l1;
}
}
