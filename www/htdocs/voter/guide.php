<?php

	
	$Statescountries = array (
			"Alabama" => "AL", "Alaska" => "AK", "American Samoa" => "AS", "Arizona" => "AZ", "Arkansas" => "AR", 
			"Austria" => "AT", "Belgium" => "BE", "Bulgaria" => "BG", "California" => "CA", "Colorado" => "CO", 
			"Connecticut" => "CT", "Croatia" => "HR",	"Cyprus" => "CY", "Czech Republic" => "CZ", "Delaware" => "DE", 
			"Denmark" => "DK", "District of Columbia" => "DC", "Dominican Republic" => "DO", "Estonia" => "EE", 
			"Finland" => "FI", "Florida" => "FL", "France" => "FR", "Georgia" => "GA", "Germany" => "GE", 
			"Greece" => "GR", "Guam" => "GU",	"Haiti" => "HT", "Hawaii" => "HI", "Hungary" => "HU", "Idaho" => "ID", 
			"Illinois" => "IL", "Indiana" => "IN", "Iowa" => "IA", "Ireland" => "IE", "Italy" => "IT", "Kansas" => "KS", 
			"Kentucky" => "KY", "Latvia" => "LV", "Lithuania" => "LT", "Louisiana" => "LA", "Luxembourg" => "LU", 
			"Maine" => "ME", "Malta" => "ML", "Maryland" => "MD", "Massachusetts" => "MA", "Mexico" => "MX", 
			"Michigan" => "MI", "Minnesota" => "MN", "Mississippi" => "MS",	"Missouri" => "MO", "Montana" => "MT", 
			"Nebraska" => "NE", "Netherlands" => "NL", "Nevada" => "NV", "New Hampshire" => "NH", "New Jersey" => "NJ",
			"New Mexico" => "NM", "New York" => "NY", "North Carolina" => "NC", "North Dakota" => "ND",
			"Northern Mariana Islands" => "MP", "Ohio" => "OH", "Oklahoma" => "OK", "Oregon" => "OR", 
			"Pennsylvania" => "PA", "Poland" => "PL", "Portugal" => "PT", "Puerto Rico" => "PR", "Rhode Island" => "RI",
			"Romania" => "RO", "Slovakia" => "SK", "Slovenia" => "SI", "South Carolina" => "SC", "South Dakota" => "SD", 
			"Spain" => "ES", "Sweden" => "SE", "Tennessee" => "TN", "Texas" => "TX", "U.S. Virgin Islands" => "VI", 
			"Utah" => "UT", "Vermont" => "VT", "Virginia" => "VA", "Washington" => "WA", "West Virginia" => "WV", 
			"Wisconsin" => "WI", "Wyoming" => "WY"
	);

	$activeccs = NULL;
	$addtopics = date("ymd",time());
	
	require_once $_SERVER["DOCUMENT_ROOT"] . "/../libs/common/verif_nolog.php";
	if ( $MobileDisplay == true ) { $TypeEmail = "email"; $TypeUsername = "username";
	} else { $TypeEmail = "text"; $TypeUsername = "text"; }
	require_once $_SERVER["DOCUMENT_ROOT"] . "/../libs/db/db_welcome.php";
	
	if ( ! empty ($_GET["k"])) {
	  $middleuri = $_GET["k"];
  }
  
  preg_match('/^([A-Za-z0-9]+)-(.*)$/', $middleuri, $matches, PREG_OFFSET_CAPTURE);
  $CandidateElection_ID = preg_replace('/[^0-9.]+/', '', alphatonumber($matches[1][0]));
  $addtopics = time();
	
	$r = new welcome();	
	$ListState = $r->ListElections();	
	# WriteStderr($ListState, "List Election");
	
	$ActiveStateWithElection = [];

	foreach ($ListState as $var) {
    if (!empty($var["DataState_Abbrev"])) {
      $ActiveStateWithElection[$var["DataState_Abbrev"]] = true;
    }

    $StateName[$var["DataState_Abbrev"]] = $var["DataState_Name"];
    $StatesDates[$var["DataState_Name"]][$var["Elections_Date"]] = true;
	}
	
	WriteStderr(null, "CandidateElection_ID: $CandidateElection_ID (loop if empty)");
	if ( empty ($CandidateElection_ID)) {
		// That mean I can jump all this.
		
		$passparams = [];
		$code = $_GET["beg"] . ":" . $_GET["end"];
		
		WriteStderr(null, "Code as code: " . $code);

		if (preg_match('/b:([A-Za-z0-9+\/=]+)/', $code, $m)) {
	    if ($decoded = base64_decode($m[1], true)) {
	    	echo "I am here ....";
	    	parse_str($decoded, $passparams);
	    }
		}
			
		if (preg_match('/t(?:(\d{4})|([picpgsp][ipsordb][ramiecbutn]))/i', $code, $m)) {
			$passparams['team'] = $m[1] ?: $m[2];
		}
		if (preg_match('/s:([A-Za-z]{2})/i', $code, $m)) { $passparams['state'] = strtoupper($m[1]); }
		if (preg_match('/d(\d{8})/i', $code, $m)) { $passparams['district'] = $m[1]; }
		if (preg_match('/z(\d{5})/i', $code, $m)) { $passparams['zipcode'] = $m[1];	}	
		if (preg_match('/a:([tf])/i', $code, $m)) { $passparams["all"] = (strtolower($m[1]) === 't'); }
			
		WriteStderr($passparams, "Passed Params");
		
		/*
		$ActiveTeam  = 
		$ActiveState = 
		$ActiveDate  = 
		$ActiveZIP   = 
		*/
		/*	
		if ($passparams['n'] > 0) {
			$MyTCode = $passparams['n'];
			if ($MyTCode == 7) { $MyTCode = "soc";$ActiveTeam = "SOC"; }			
			echo "Active Team: $MyTCode<BR>";
		}
			
		if (strlen($ActiveTeam) == 3) {
			$MyTCode = strtolower($ActiveTeam);
			switch ($MyTCode) {
				case 'pir': $newid = "T0024"; break;
				case 'ipa': $newid = "T0069"; break;	
				case 'isa': $newid = "T0025"; break;
				case 'com': $newid = "T0026"; break;
				case 'pri': $newid = "T0027"; break;
				case 'gre': $newid = "T0028"; break;
				case 'soc': $newid = "T0029"; break;
				case 'pra': $newid = "T0030"; break;
				case 'lib': $newid = "T0031"; break;
				case 'cdu': $newid = "T0033"; break;
				case 'lbt': $newid = "T0035"; break;
				case 'idu': $newid = "T0032"; break;
				case 'con': $newid = "T0034"; break;
			}
		}
		
		*/
		
		foreach ($StatesDates[$StateName[$ActiveState]] as $key => $val) { $SortDates[] = preg_replace('/-/', '', $key); }
		// sort($SortDates);
		
		$ListOfStates = "\"";
		foreach ($StatesDates as $var => $index) {
			$ListOfStates .= $commas . $var; $commas = "\", \"";		
		}
		$ListOfStates .= "\"";
		
		WriteStderr($ListOfStates, "List Election");
		#WriteStderr($Dates, "Dates");
		#WriteStderr($StatesDates, "States Dates");
		
		if ( ! empty ($ActiveZIP)) {
				// Get the Table for that zip
				$resultzip = $r->ListDistrictsAndTablesForZip($ActiveZIP);
		
			
			foreach ($resultzip as $var) {
				$StateID["state"] = $var["DataState_ID"];
				$StateID["statename"] = $var["DataState_Abbrev"];
			}
			
			$resultpositions = $r->ListElectionPositions($StateID["state"]);	
			$result = $r->CandidatesForElection(ElectionDateFrom: (empty ($ActiveDate) ? "NOW" : $ActiveDate), 
																					ElectionState: $StateID["statename"],
																					ActiveTeam: $ActiveTeam);
									
			WriteStderr($result, "CandidateForElections DatabaseQuery");
			
			foreach ($resultpositions as $var) {		
				switch ($var["ElectionsPosition_Location"]) {
					case "table":
						
						// echo "<PRE>" . print_r($resultzip,1) . "</PRE>";
						WriteStderr($resultzip, "Result Zip");
						
						foreach ($resultzip as $vor) { // This is to check the type of geographical location								
							$ADEDValue = $vor["DataDistrict_StateAssembly"]  . str_pad($vor["DataDistrict_Electoral"], 3, "0", STR_PAD_LEFT);
							foreach($result as $vir) {  // Does the candidate fall into the geographical area?
								if ( $vir[$vor["ElectionsPosition_DBTableName"]] == "ADED" && $vir["CANDVALUE"] == $ADEDValue) {
									$ListCandidate[$vir["Elections_Date"]][$vir["CANDPROFID"]] = $vir;
								}
							}
						}
						
					break;
					
					case "partycall":
						foreach ($resultzip as $vor) { // This is to check the type of geographical location				
							foreach($result as $vir) {  // Does the candidate fall into the geographical area?
								if ( $vir["CANDDTABLE"] == $vor["ElectionsPosition_DBTable"] && $vir["CANDVALUE"] == $vor["ElectionsPartyCall_ConversionValue"]) {
									$ListCandidate[$vir["Elections_Date"]][$vir["CANDPROFID"]] = $vir;
								}
							}
						}
						
					break;
					
					case "state":
						foreach($result as $vor) {
							if ( $var["ElectionsPosition_DBTable"] == $vor["CANDDTABLE"]) {
								$ListCandidate[$vor["Elections_Date"]][$vor["CANDPROFID"]] = $vor;	
							}
						}
					break;
				}
			}
			
			ksort($ListCandidate);
			$result = array();
			if (! empty ($ListCandidate)) {
				foreach ($ListCandidate as $var => $index) {
					foreach ($index as $vor => $newindex) {
						$result[] = $newindex;
					}
				}
			}
			
			#print "<PRE>" . print_r($result,1) . "</PRE>";
			
		} else {
				
			WriteStderr($passparams, "Result before over Active");
			/*	
			foreach($passparams as $var) {
				$ActiveStateWithCandidate[$var] = true;
			}
			*/
			
			WriteStderr($ActiveStateWithCandidate, "Going over Active");
			
			$result = $r->CandidatesForElection(
				ElectionDateFrom: (empty ($ActiveDate) ? "NOW" : $ActiveDate), 
				ElectionState: $passparams["state"],
				ActiveTeam: $ActiveTeam, 
				NotOnBallot: 'no',
				SQLTables: [
					"Candidate_DispName", "CandidateProfile.CandidateProfile_ID", "PublicProfile_NotOnBallot", 
					"PublicProfile_PublishProfile", "PublicProfile_Elected", "Elections_Date", "Elections_Text", 
					"CandidateProfile_PicFileName", "CandidateProfile_Alias", "CandidateElection_Text", 
					"Candidate_Party", "CandidateElection.CandidateElection_ID"
	     	]
			);
			// WriteStderr($result, "Candidate List");
		}
		
		
		$HeaderTwitter = "yes";
		$HeaderTwitterTitle = "Rep My Block - Universal Voter Guide";
		$HeaderTwitterPicLink = "https://static.repmyblock.org/pics/paste/UniversalVoterGuide.jpg";
		$HeaderTwitterDesc = "Rep My Block Voter Guide, the only voter guide that don't restrict the candidate.";
		$HeaderOGTitle = "Rep My Block Voter Guide.";
		$HeaderOGDescription = "Rep My Block Voter Guide, the only voter guide that don't restrict the candidate.";
		$HeaderOGImage = "https://static.repmyblock.org/pics/paste/UniversalVoterGuide.jpg"; 
		$HeaderOGImageWidth = "921";
		$HeaderOGImageHeight = "477";
	
	} else {

		// This is to search one single election.
		
		$result = $r->CandidatesForElection(
			CandidateElectionID: $CandidateElection_ID,
			NotOnBallot: 'no',
			SQLTables: [
				"Candidate_DispName", "CandidateProfile.CandidateProfile_ID", "PublicProfile_NotOnBallot", 
				"PublicProfile_PublishProfile", "PublicProfile_Elected", "Elections_Date", "Elections_Text", 
				"CandidateProfile_PicFileName", "CandidateProfile_Alias", "CandidateElection_Text", 
				"Candidate_Party", "CandidateElection.CandidateElection_ID"
     	]
		);
		
		WriteStderr($result, "CandidateELECTIONID");
		
		$HeaderTwitter = "yes";
		$HeaderTwitterTitle = "Rep My Block - Universal Voter Guide";
		$HeaderTwitterPicLink = "https://static.repmyblock.org/pics/paste/UniversalVoterGuide.jpg";
		$HeaderTwitterDesc = PrintShortDate($result[0]["Elections_Date"]) . " - " . $result[0]["Elections_Text"] . " - " . $result[0]["CandidateElection_Text"]; 
		$HeaderOGTitle = "Rep My Block Voter Guide.";
		$HeaderOGDescription = $HeaderTwitterDesc;
		$HeaderOGImage = "https://static.repmyblock.org/pics/paste/UniversalVoterGuide.jpg"; 
		$HeaderOGImageWidth = "921";
		$HeaderOGImageHeight = "477";
		
	}

/*
	foreach($passparams as $var) {
		$ActiveStateWithCandidate[$var] = true;
	}
	*/
			
	if (empty($result) && ! empty ($ActiveTeam)) {
		$result = $r->GetTeamInfo($ActiveTeam);
	}

	include $_SERVER["DOCUMENT_ROOT"] . "/common/headers.php"; 
?>


<form autocomplete="off" method="post" action="">
	
<DIV class="main">

	<div class="sticky-stack">
  <div class="state-flag-bar">
  	<DIV class="right f80bold">Voter Guide<?= (empty (!$StateName[$ActiveState]) ? " for " . $StateName[$ActiveState] : NULL) ?></DIV>
 		<DIV class="right f60">The information in this guide follows the <B><A HREF="https://politicalcenter.org">Political Center</a></B> ideological guidelines.</DIV>
 		
		<?php
			foreach ($Statescountries as $CountryName => $CountryFlag) {
    		$activeccs = !empty($ActiveStateWithElection[$CountryFlag])? NULL : " flagnonselected";
		?>
    <A class="flag-link" data-state="<?= htmlspecialchars($CountryName) ?>"
       HREF="/<?= $BuildURLBeg . (($ActiveState != $CountryFlag) ? "s:" . strtolower($CountryFlag) : "rset") . $BuildURLEnd ?>"
       ALT="<?= htmlspecialchars($CountryName) ?>"><IMG SRC="/images/flags/<?= htmlspecialchars($CountryFlag) ?>.png" class="flag <?= $ActiveState != $CountryFlag ? $activeccs : NULL ?>"></A>
		<?php } ?>
	 </div>
	 
	
<DIV style="padding-bottom: 15px;padding-top: 10px;font-size: 1.5rem;">
	
	 <?php 
	$passparams["all"] = $passparams["all"] ?? true;
	
	switch($passparams["all"]) {
		case true:
			$theref = "/a:f";
			$thetext = "Show only candidates with pictures";
			break;
		case false:
			$theref = "/a:t";
			$thetext = "Show all candidates";
			break;
	}
?>
  	<B><A HREF="<?= $theref ?>"><?= $thetext ?></A></B>.<BR>			
	
          
        </DIV>
 		<?php /*
  		<DIV class="field">
        <input type="text" id="placeSearch" list="places" autocorrect="off" class="input" name="address" placeholder=" " style="max-width: 380px;">
         <label for="placeSearch">Enter Address</label>
				<INPUT CLASS="f60bold" TYPE="Submit" NAME="signin" VALUE="Search Address">
  			<datalist id="places"></datalist>
			</DIV>
				*/?>
				
			<DIV class="field" style="display:flex; align-items:stretch;">
        <input type="text" id="candidateSearch" list="candidates" autocorrect="off" class="input" name="candidatename" placeholder=" " style="max-width: 500px;">
  			<label for="candidateSearch">Enter Candidate's Name</label>	
  			<input style="margin-left: 10px;" class="f80" type="submit" id="searchCandidateBtn" value="Search Candidate">
  		</DIV>
  			<div>
 

    <a href="/<?= $middleuri ?>/user/contact">
        If you don't see a candidate or race listed, please contact us</a>.
</div>
	
<BR>

<?php
$firsttime = true;
$PrevDateDesc = null;
$PrevElectionID = null;


if (!empty($result)) {
  foreach ($result as $var) {

    if (!empty($var["CandidateProfile_ID"]) &&
        $var["CandidateProfile_NotOnBallot"] != 'yes' &&
        $var["CandidateProfile_PublishProfile"] != 'no') {

      /*
       * If all is false, skip candidates without a picture.
       * If all is true, display all candidates.
       */
      if (!$passparams["all"] &&
          empty($var["CandidateProfile_PicFileName"])) {
        continue;
      }

      $DateDesc = PrintShortDate($var["Elections_Date"]) .
                  " - " . $var["Elections_Text"];

      $PicturePath = "/shared/pics/" .
        (!empty($var["CandidateProfile_PicFileName"]) ?
          $var["CandidateProfile_PicFileName"] :
          "0000/NoPicture.jpg");

      $FullAlias = preg_replace(
        '/[^a-zA-Z0-9]+/',
        '',
        $var["CandidateProfile_Alias"]
      );

      $DetailURL = "/" . numbertoalpha($var["CANDPROFID"]) .
                   "_" . strtolower($FullAlias);

      /* Detect new batch */
      $NewBatch =
        ($PrevDateDesc !== $DateDesc) ||
        ($PrevElectionID !== $var["CandidateElection_ID"]);

      /* Close previous batch */
      if ($NewBatch && !$firsttime) {
        echo "</div>"; // .election-batch
      }

      /* Open new batch and print headers */
      if ($NewBatch) {

        $URLElection = "/" .
          numbertoalpha($var["CandidateElection_ID"]) . "-" .
          PrintURLDate($var["Elections_Date"]) . "-" .
          $var["CANDDTABLE"] . "-" .
          $var["CANDVALUE"];

        ?>
        <div class="election-batch">
          <div class="election-header f60bold">
            <?= $DateDesc ?>
          </div>

          <div class="district-header f60">
            <a href="<?= $URLElection ?>">
              <?= $var["CandidateElection_Text"] ?>
            </a>
          </div>
        <?php
      }
      ?>

      <!-- Candidate card -->
      <div class="candidate-card frame">

        <span class="ribbon <?= strtolower($var["Candidate_Party"]) ?>">
          <?= $var["Candidate_Party"] ?>
        </span>

        <a href="<?= $DetailURL ?>">
          <img src="<?= $PicturePath ?>" class="imgcandidate">
        </a>

        <div class="candidate-name">
          <?= ucwords(strtolower($var["CandidateProfile_Alias"])) ?>
        </div>

      </div>

      <?php

      $PrevDateDesc = $DateDesc;
      $PrevElectionID = $var["CandidateElection_ID"];
      $firsttime = false;
    }
  }

  /* Close last batch */
  if (!$firsttime) {
    echo "</div>";
  }
}

/* Display message if no candidates were displayed */
if ($firsttime) {
  ?>
  <h2>The guide is empty at this time.</h2>
  <?php
}
?>
		<div id="scroll-sentinel"></div>
		</DIV>

<br style="clear:both">


<P>
	<DIV class="right f80">Notice to voters and candidates</DIV>
	
	<P>
		If you are a voter and would like to receive an update on the election in your 
		district, you can <A HREF="/<?= $middleuri ?>/register/user">register</A>, 
		and we'll email you with the latest voter guide before the election.
	</P>
	
	<P>
		We do not sell your information to any candidate, and we don't track you as per 
		our <A HREF="/<?= $middleuri ?>/policies/privacy">Privacy Policy</A>.
	</P>
	
	<P>
		Any candidate can update the voter guide by updating their information by
		<A HREF="/<?= $middleuri ?>/register/user">registering</A>. 
	</P>

	<DIV class="right f60">	
		<A HREF="<?= PrintReferer() ?>">Return to previous menu</A></B>
	</DIV>
		
</P>

</DIV>
</DIV>
</FORM>

		
<?php include $_SERVER["DOCUMENT_ROOT"] . "/common/footer.php"; ?>
<script>
function updateStickyHeights() {
  const flags = document.querySelector('.state-flag-bar');
  const date  = document.querySelector('.election-header');

  if (!flags || !date) return;

  document.documentElement.style.setProperty(
    '--flags-h',
    flags.offsetHeight + 'px'
  );

  document.documentElement.style.setProperty(
    '--date-h',
    date.offsetHeight + 'px'
  );
}

window.addEventListener('load', updateStickyHeights);
window.addEventListener('resize', updateStickyHeights);
</script>
<script>
let offset = 600;
let loading = false;
let done = false;

const sentinel = document.getElementById('scroll-sentinel');

const observer = new IntersectionObserver(entries => {
  if (entries[0].isIntersecting && !loading && !done) {
    loadNextBatch();
  }
}, {
  rootMargin: '800px'   // 🔑 preload before bottom
});

observer.observe(sentinel);

function loadNextBatch() {
  loading = true;

	const params = new URLSearchParams({
	  offset: offset,
	  state: '<?= $ActiveState ?>',
	  date: '<?= $ActiveDate ?? "NOW" ?>',
	  team: '<?= $ActiveTeam ?>'
	});

	const encoded = btoa(params.toString());

  fetch('/' + encodeURIComponent(encoded) + '/voter/load_candidates')
    .then(res => res.text())
    .then(html => {
      if (html.trim() === '') {
        done = true;
        observer.disconnect();
        return;
      }

      sentinel.insertAdjacentHTML('beforebegin', html);
      offset += 600;
      loading = false;

      // 🔑 recalc sticky heights after DOM changes
      updateStickyHeights();
    })
    .catch(() => loading = false);
}
</script>

		<script>
let selectedAddresses = [];

const input = document.getElementById("placeSearch");
const datalist = document.getElementById("places");


if (input && datalist) {

	input.addEventListener("input", async function () {
	  const q = this.value.trim();

	  if (q.length < 3) {
	    datalist.innerHTML = "";
	    return;
	  }

	  const response = await fetch("/" + encodeURIComponent(q) + "/voter/autocomplete_address");
	  selectedAddresses = await response.json();

	  datalist.innerHTML = "";

	  selectedAddresses.forEach(address => {
	    const option = document.createElement("option");
	    option.value = address.label;
	    datalist.appendChild(option);
	  });
	});

	input.addEventListener("change", function () {
	  const selected = selectedAddresses.find(
	    address => address.label.toLowerCase() === this.value.toLowerCase()
	  );

	  if (!selected) return;

	  console.log("Selected address:", selected);

	  if (typeof map !== "undefined") {
	    map.setView([selected.lat, selected.lon], 16);

	    L.popup()
	      .setLatLng([selected.lat, selected.lon])
	      .setContent(selected.label)
	      .openOn(map);
	  }
	});
}
document.addEventListener("DOMContentLoaded", () => {
    const search = document.getElementById("candidateSearch");
    const datalist = document.getElementById("candidates");

    let timer = null;
    let controller = null;

    search.addEventListener("input", function () {
        const q = this.value.toLowerCase().trim();

        clearTimeout(timer);

        let visibleCount = 0;

        document.querySelectorAll(".candidate-card").forEach(card => {
            const name = card.querySelector(".candidate-name")
                .textContent
                .toLowerCase();

            const match = q === "" || name.includes(q);

            card.style.display = match ? "" : "none";

            if (match && q !== "") {
                visibleCount++;
            }
        });

        document.querySelectorAll(".election-batch").forEach(batch => {
            const visible = batch.querySelectorAll(
                '.candidate-card:not([style*="display: none"])'
            ).length;

            batch.style.display = visible > 0 ? "" : "none";
        });

        if (q.length < 3 || visibleCount > 0) {
            datalist.innerHTML = "";
            return;
        }

        timer = setTimeout(async () => {
            try {
                if (controller) controller.abort();
                controller = new AbortController();

                const response = await fetch(
                    "/" + encodeURIComponent(q) + "/voter/autocomplete_candidates",
                    { signal: controller.signal }
                );

                const data = await response.json();

                datalist.innerHTML = "";

                data.forEach(row => {
                    const option = document.createElement("option");

                    option.value =
                        row.CandidateProfile_Alias ||
                        row.Candidate_DispName ||
                        row.name ||
                        row;

                    datalist.appendChild(option);
                });

            } catch (err) {
                if (err.name !== "AbortError") {
                    console.error(err);
                }
            }
        }, 250);
    });
});
</script>


<script>
document.getElementById('searchCandidateBtn').addEventListener('click', function (e) {
  e.preventDefault();

  const q = document.getElementById('candidateSearch').value.trim();

	fetch('/' + encodeURIComponent(q) + '/voter/search_candidate', {
    method: 'GET'
	})
  .then(response => response.json())
  .then(data => {
    console.log(data);

    // Example: do something with returned candidates
    if (data.ok) {
    	document.querySelectorAll('.election-batch').forEach(el => {
      	el.remove();
    	});

	    const container = document.querySelector('.sticky-stack');

	    data.candidates.forEach(row => {

	        const html = `
	            <div class="candidate-card frame">
	                <span class="ribbon ${row.Candidate_Party.toLowerCase()}">
	                    ${row.Candidate_Party}
	                </span>

	                <a href="${row.DetailURL}">
	                    <img src="${row.PicturePath}" class="imgcandidate">
	                </a>

	                <div class="candidate-name">
	                    ${row.CandidateProfile_Alias}
	                </div>
	            </div>
	        `;

	        container.insertAdjacentHTML('beforeend', html);
	        
	    });
	  }
	})
	.catch(err => {
	    console.error('AJAX error:', err);
  });
});
</script>

</BODY>
</HTML>