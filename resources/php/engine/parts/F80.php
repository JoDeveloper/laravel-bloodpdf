<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F80 {
public static function run($l0) {
$l1 = 0;
if (((($l0 & 4294967040) !== 1536))) { goto B2; }
$s0 = ((namespace\__loadI328U((($l0 + 1238617) & 0xFFFFFFFF))) & 8) >> (3 & 31);
return $s0;
B2:
if ((($l0 >= 768))) { goto B9; }
$s0 = 0;
return $s0;
B9:
if ((((($l0 + 4294965046) & 0xFFFFFFFF) > 53))) { goto B17; }
if ((($l0 === 2274))) { goto B16; }
goto B15;
B17:
if ((($l0 === 1809))) { goto B15; }
B16:
if ((((($l0 + 4294965456) & 0xFFFFFFFF) < 27))) { goto B27; }
if ((((($l0 + 4294965871) & 0xFFFFFFFF) < 45))) { goto B27; }
$l1 = ($l0 + 4294965825) & 0xFFFFFFFF;
if ((($l1 > 8))) { goto B32; }
if ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 365)) { goto B27; }
B32:
if ((((($l0 + 4294964992) & 0xFFFFFFFF) < 3))) { goto B27; }
$t11 = ($l0 + 4294964934) & 0xFFFFFFFF;
if ($t11 === 0) { goto B27; } elseif ($t11 === 1) { goto B41; } elseif ($t11 === 2) { goto B27; } else { goto B42; }
B42:
if ((($l0 === 2381))) { goto B27; }
B41:
if ((((($l0 + 4294964927) & 0xFFFFFFFF) < 8))) { goto B27; }
$l1 = ($l0 + 4294964911) & 0xFFFFFFFF;
if ((($l1 > 18))) { goto B51; }
if ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 393343)) { goto B27; }
B51:
if ((($l0 === 3633))) { goto B27; }
if ((((($l0 + 4294963660) & 0xFFFFFFFF) < 7))) { goto B27; }
if ((((($l0 + 4294958896) & 0xFFFFFFFF) < 48))) { goto B27; }
if (((($l0 & 4294967232) === 7616))) { goto B27; }
if ((((($l0 + 4294960464) & 0xFFFFFFFF) < 80))) { goto B27; }
if ((($l0 < 880))) { goto B27; }
if ((((($l0 + 4294963641) & 0xFFFFFFFF) < 8))) { goto B27; }
$s0 = (int)((($l0 & 4294967280) === 65056));
return $s0;
B27:
$s0 = 1;
return $s0;
B15:
return 1;
}
}
