<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project 2</title>
    <link rel="icon" type="image/x-icon" href="logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <link href="project.css" rel="stylesheet">
</head>
<body>
    <div class="m-4">
    <nav class="navbar navbar-light" style="background-color: #ddeeff;">
        <div class="container-fluid">
            <a href="#" class="navbar-brand">
                <img src="logo.png" height="34" alt="RemoteLab">
            </a>
            <h3 class="nav-item brand">Remote Lab</h3>
            <a href="main.html" class="nav-item nav-link">Home</a>
            <a href="list.php" class="nav-item nav-link">List Of Projects</a>
            <a href="#" class="nav-item nav-link">Contact Us</a>
            <a href="#" class="nav-item nav-link" >About us</a>
            <?php
            $email=$_GET['email'];
            echo"<div class='navbar-nav ms-auto'>
                <a id='ac' href='../index.php' class='nav-item nav-link btn btn-outline-secondary'ata-toggle=' tooltip' data-placement='top' title='$email'>
                Login or Sign Up
                </a>
            </div> "
            ?>
        </div>
    </nav>
    <?php
      $email=$_GET['email'];
    ?>
    <script>
        document.getElementById('ac').innerHTML = "Logout";
    </script>
    </div>
    <div class='info'>
        <h2>Inverting Amplifier</h2>
        <br>
        <h3>1. Theory</h3>
        <p>&emsp;&emsp;&emsp;The inverting amplifier is an amplifier that inverts the input signal. If the input signal is a positive voltage the output will be a voltage with negative polarity. Similarly if we provide negative input voltage, we will get positive output voltage. If the input signal is a sine wave voltage of 1KHz,then output will be sine wave voltage of the same frequency with 180◦ phase shift. The inverting amplifier is useful in analog signal processing and serves as a building block to implement larger circuits. The circuit is shown in the figure 1. The gain of the circuit can be computed by the formula,
        </p> 
        <br>
        <div class="eq-c">
        A<sub>inv</sub> =
        <div class="fraction">
            <span class="fup">&#9472;Rf</span>
            <span class="bar">/</span>
            <span class="fdn">R1</span>
        </div>
        </div>
        <br>
        <p> &emsp;&emsp;&emsp;where A<sub>inv</sub> is gain of the inverting amplifier and Rf , R1 are the feedback and input resistors respectively. In the next section we are going to derive this formula but before that let&#39;s understand a powerful concept called virtual short. We know that operational amplifier is a differential amplifier with extremely high differential gain (Ad). For ideal opamp Ad is infinite. For the purpose of analysis, we assume that an ideal opamp is used to build the inverting amplifier. Due to infinite differential gain, the ideal opamp requires zero differential input voltage, to produce any finite output, This makes the inverting terminal to go to the same potential as non&#9472;inverting terminal. These terminals are two different terminals, yet have same potential. Therefore the inverting and non-inverting terminals are considered to have Virtual Short. This is a powerful concept that simplifies the analysis of the opamp circuits. There are certain circuit conditions under which the virtual short exists. Practically, virtual short exists if,<br>
        1. There is negative feedback used in the circuit.<br>
        2. The output is not in saturation, (i.e.) V<sub>0</sub> < V <sub>sat</sub> <br>
        3. The operating frequency is such that the open loop gain of the opamp is very high.<br>
        </p>
        <br>
        <h3>2. Circuit Analysis</h3>
        <h4>Gain Analysis</h4>
        
        <p> &emsp;&emsp;&emsp;Using the Virtual Short concept, we can analyze the inverting amplifier. In the circuit shown in figure 1, the non-inverting terminal is grounded. Therefore, we can write,</p>
        <br>
        <div class="eq-c">
        V <sub> noninv </sub>= 0
        </div>
        <br>
        
        <p> &emsp;&emsp;&emsp;As there is negative feedback, assuming the output not in saturation, we can apply virtual short concept (i.e.), the inverting terminal also will be at ground potential. Since the inverting terminal 24 Inverting, Non-inverting Amplifier is at ground potential without being physically grounded, it is referred as Virtual Ground.</p>
        <br>
        <div class="eq-c">
        V<sub>inv</sub> = 0 
        </div>

        <br>
        <div class="eq-c">
        I<sub>R1</sub> =
        <div class="fraction">
            <span class="fup">V <sub>R1</sub></span>
            <span class="bar">/</span>
            <span class="fdn">R1</span>
        </div>
        </div>
        <br>
        
        &emsp;&emsp;&emsp;Since Vinv = 0, the voltage across R1 is the same as input voltage.
        
        <div class="eq-c">
        I<sub>R1</sub> =
        <div class="fraction">
            <span class="fup">V <sub>in</sub></span>
            <span class="bar">/</span>
            <span class="fdn">R1</span>
        </div>
        </div>
        <br>
        
        &emsp;&emsp;&emsp;Since the input resistance of an ideal opamp is infinite, the current through Rf will be same
        as that through R1. Therefore,
        <br>
        <div class="eq-c">
        I<sub>Rf</sub> =I<sub>R1</sub> 
        </div>
        <br>
        &emsp;&emsp;&emsp;The inverting terminal of opamp is at ground potential. Hence the output voltage is the same as
        the voltage across Rf .
        <br>
        <div class="eq-c">
        V<sub>0</sub> =&#9472;IRf · Rf 
        </div>
        <br>
        &emsp;&emsp;&emsp;Taking Vin on the left side of equation 2.6, the voltage gain Av of the inverting amplifier is given
        by,
        <br>
        <div class="eq-c">
        A<sub>v</sub> =
        <div class="fraction">
            <span class="fup">V <sub>0</sub></span>
            <span class="bar">/</span>
            <span class="fdn">V <sub>In</sub></span>
            <span class="fup">=&#9472;R<sub>f</sub></span>
            <span class="bar">/</span>
            <span class="fdn">R <sub>1</sub></span>
        </div>
        </div>
        <br>
        <p> &emsp;&emsp;&emsp;Thus it is seen from equation 2.7 that, the gain of the inverting amplifier is independent of the active components (opamp) and depends only on the passive components (resistors). This feature is extremely important because the active components are sensitive to changes in temperature. Passive components are more stable w.r.t. temperature. Thus the circuit gain remains unchanged even if the temperature changes.
        </p>
        <br>
        <h4>Input Resistance</h4>
        <p>
        &emsp;&emsp;&emsp;The input resistance of a circuit is given by the equation, Ri = (Vin/Iin), where, Vin is the input voltage and Iin is the input current. If we apply virtual short concept, the Vinv = 0. Therefore, the VR1 = V in. So, The Iin is given by, Iin = Vin/R1 Therefore, the input resistance is the same as R1. (i.e.), Ri = R1.
        </p>
        <br>
        <h4>Output Resistance</h4>
        <p>
        &emsp;&emsp;&emsp;The output resistance of a circuit is same as the output resistance of the OpAmp used. For IC741,
        its value typically is 75Ω.</p>

        <br>


        <h3>3. Circuit Designing</h3>
        <h4>Specifications</h4>
        
        &emsp;&emsp;&emsp;Following are the important specifications of an inverting amplifier. Let’s start with some values
        of these specs. <br>
        1. Circuit gain = 10 <br>
        2. Input Resistance = 1K <br>
        3. Supply voltage= ± 12V <br>

        <h4>Circuit Diagram</h4>
       
        <h4>Design Steps</h4>
        <p>
        1. Calculate Rf and R1: This can be done by using the equation of gain. Since, both Rf and R1 decide the gain, we need to select one resistor and calculate the other resistor. Now, it is always better to select R1 first, since the input resistance is given. For inverting amplifier the input resistance Rin = R1. Therefore, R1 = 1K. The Rf can be calculated as, Rf = (Circuit Gain) R1 = (10) R1 = 10K. <br>
        2. Decide the standard values for Rf and R1: In this design, incidentally, the values of Rf and R1 are available standard values. In case the calculated values are different than standard values, we need to choose the nearest standard (available) values, such that, the requirement is fulfilled. <br>
        3. Decide the tolerance: The tolerance of Rf and R1 depends on the requirements. Usually if low gain tolerance is needed, 1% tolerance resistors can be selected. <br>
        4. Decide the power rating: The power rating of the resistors can be decided by considering the worst case conditions. For example, if we assume, Vout to be max. 12V, then, the power dissipation in Rf will be (12)(12)/Rf = 0.0144 W = 14 mW. Thus, 125mW or 250mW resistors can be used. <br>
        5. Decide the OpAmp: Since no specific information is given regarding the frequency range, we will use the general purpose OpAmp, IC741. <br>
        </p>

        <h3>4. Performance Verification with DC input</h3>
        <h4>Equipment and Components</h4>
        <p>
        The required Equipment and Components is as follows: <br>
        1. Signal Generator (0-1MHz) <br>
        2. Dual Power Supply ±12V, 200mA <br>
        3. Variable Power Supply (0-30V, 100mA) <br>
        4. Digital Oscilloscope (20MHz) with probes <br>
        5. Digital Multimeter  <br>
        6. Experimental Chassis or Bread-board <br>
        7. Connecting wires (Single strand as well as multi strand) <br>
        8. Two resistors (1K, 10K preferred. If not available, Other resistors near these values can be used.) <br>
        9. Operational Amplifier IC: LM741 (You may use LM324, LF356, OP07, TLO74 also. Before using these ICs, refer to the pinout of the corresponding IC. If you want to replace 741 by other IC, the pin out of the other IC must be the same as the pinout of 741. If the pinout is different, then you need to assemble the circuit on breadboard with proper connections.) <br>
        </p>

        <h3>Procedure</h3>
        <p>
        1. Find printed values of given resistors using resistor colour codes. <br>
        2. Check all the table equipment for proper functioning. <br>
        3. Set the dual power supply voltage to ±12V (or ±15V). Set the variable power supply voltage to +1 Volt DC. <br>
        4. Assemble the circuit on the breadboard. Connect the dual power supply to the op-amp power pins. Connect the variable power supply to the input of the inverting amplifier. Verify the connections. Show the connections to the instructor. <br>
        5. Set the multi-meter on correct range (typically 20V range). Vary the DC input voltage and measure voltages at all points in the circuit. While taking every reading check if the virtual short is present. Calculate the voltage gain of the inverting amplifier. Compare with the gain as per the formula. <br>
        6. To test the circuit with AC input, connect the signal generator to the input of the invertingamplifier. Apply input such that the output does not go into saturation. Observe the waveforms at input and output. Also observe the signal at inverting terminal of opamp. Verify that, virtual short exists. <br>
        7. Increase the AC input such that the output is clipped. Observe the waveforms at all points in the circuit. Verify that, virtual short exists only for the part of the waveform where the output is not clipped. <br>
        8. Repeat all the steps for the circuit of non-inverting amplifier. <br>
        </p>


        
        <?php
        echo "<a  class='btn1' href='slot.php?email=$email' >Book</a>";?>
        <?php
            include('db.php');
            $a="false";
            $query=mysqli_query($conn,"SELECT * FROM `booking_project2` WHERE email LIKE '$email'");
            $row=mysqli_fetch_assoc($query);
            if(mysqli_num_rows($query))
            {
                $data=$row['slots'];
                $now = new DateTime(null, new DateTimeZone('Asia/Kolkata'));
                $hour=$now->format('H');  
                $hour1=substr($data,0,2);
                echo "<script>console.log(typeof $hour1 );</script>";
                if($hour1==$hour)
                {    
                    echo "<script>console.log('yes');</script>";
                    $a="true";
                }
            }
            else {
            $a="false";
            }
            ?>
        <button onclick="start()" class='btn1' ><a  >Start the Project</a></button>

        <script>
        function start() {
            const time1 = new Date();
            console.log(time1.getMinutes());
            var da=<?php echo $a; ?>;
            console.log(typeof da);
            if(da)
            {
            var myWindow = window.open("data taker.html", "_blank");

            // Wait for 10 seconds
            setTimeout(function() {
            // Close the window
            myWindow.close();
            }, (60000*60)-(time1*60000));
            }
            else{
            alert("no found");
            }
        }
        </script>
        
    </div>
    
</body>
</html>