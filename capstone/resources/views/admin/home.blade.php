<style>
    .popup {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
}

.popup-content {
    background-color: white;
    width: 40%;
    margin: 10% auto;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.3);
}

.popup-buttons {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 20px;
}

.close {
    position: absolute;
    right: 15px;
    top: 10px;
    font-size: 25px;
    cursor: pointer;
}

</style>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<meta name="csrf-token" content="{{ csrf_token() }}">
<x-adminDashboardLayout>
        <div class="row">
            <!-- start head content -->
            

            <div class="col-lg-6">
                <div id="money">
                    <div class="card">
                        <div id="chart" style="width:100%; height:270px;">
                            <x-admin.singlebarChart/>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div id="money">
                    <div class="card">
                        <div id="chart" style="width:100%; height:270px;">
                            <x-admin.multiplebarChart/>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end head content -->
            
            <!-- start analytics -->
            <div class="col-lg-3">
                <div class="analytics">
                    <div class="card">
                        <div class="icon"><i class="fa fa-video"></i></div>
                        <div class="text">
                            <h1>{{$projectcount}}</h1>
                            <p>Total Projects</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="analytics">
                    <div class="card">
                        <div class="icon"><i class="fab fa-vimeo-v"></i></div>
                        <div class="text">
                            <h1>{{$adminProjectsCount}}</h1>
                            <p>Supervised Projects</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="analytics">
                    <div class="card">
                        <div class="icon"><i class="fa fa-users"></i></div>
                        <div class="text">
                            <h1>{{$usercount}}</h1>
                            <p>Total users</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="analytics">
                    <div class="card">
                        <div class="icon"><i class="fa fa-envelope"></i></div>
                        <div class="text">
                            <h1>{{$registeredGradStudents }}/{{$gradStudents}}</h1>
                            <p>Registered Graduated Students</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end analytics -->
            
            <!-- start user -->
            
            


        </div>
</x-adminDashboardLayout>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Handle popups
        document.querySelectorAll(".read-message").forEach(button => {
            button.addEventListener("click", function() {
                let popupId = this.getAttribute("data-popup-id");
                document.getElementById(popupId).style.display = "block";
            });
        });

        document.querySelectorAll(".close").forEach(closeBtn => {
            closeBtn.addEventListener("click", function() {
                let popupId = this.getAttribute("data-popup-id");
                document.getElementById(popupId).style.display = "none";
            });
        });

        window.addEventListener("click", function(event) {
            document.querySelectorAll(".popup").forEach(popup => {
                if (event.target === popup) {
                    popup.style.display = "none";
                }
            });
        });

        // Handle checkbox change
        document.querySelectorAll(".feedback-view-toggle").forEach(checkbox => {
            checkbox.addEventListener("change", function() {
                let feedbackId = this.getAttribute("data-id");
                let isChecked = this.checked ? 1 : 0; // Convert to 1 or 0

                fetch(`/feedback/toggle-view/${feedbackId}`, {
                    method: "PATCH",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
                    },
                    body: JSON.stringify({ view: isChecked })
                })
                .then(response => response.json())
                .then(data => {
                    console.log("Feedback updated:", data);
                })
                .catch(error => {
                    console.error("Error updating feedback:", error);
                });
            });
        });
    });
</script>
<script>
    var chartData = @json($data);
    var ctx4 = document.getElementById('bar-chart').getContext('2d');


    var myChart4 = new Chart(ctx4, {
        type: 'bar',
        data: {
            labels: chartData.labels,
            datasets: [{
                backgroundColor: [
                    "rgba(0, 156, 255, .7)",
                    "rgba(0, 156, 255, .6)",
                    "rgba(0, 156, 255, .5)",
                    "rgba(0, 156, 255, .4)"
                ],
                data: chartData.values
            }]
        },
        options: {
            responsive: true
        }
    });
</script>
<script>
    var ctx1 = $("#worldwide-sales").get(0).getContext("2d");
    var myChart1 = new Chart(ctx1, {
        type: "bar",
        data: {
            labels: @json($data2['labels']),  // Dynamic labels from your data
            datasets: [
                {
                    label: "Fall", 
                    data: @json(array_column($data2['values'], 0)),  // Fall data
                    backgroundColor: "rgba(0, 156, 255, .7)"
                },
                {
                    label: "Spring", 
                    data: @json(array_column($data2['values'], 1)),  // Spring data
                    backgroundColor: "rgba(0, 156, 255, .5)"
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".read-message").forEach(button => {
        button.addEventListener("click", function () {

            let messageId = this.getAttribute("data-id");
            let messageContent = this.getAttribute("data-message");
            let popupId = this.getAttribute("data-popup-id");
            let popup = document.getElementById(popupId);
            let popupMessage = document.getElementById("popupMessage" + messageId);
            popupMessage.textContent = messageContent;
            popup.style.display = "block";
        });
    });

    document.querySelectorAll(".close").forEach(closeButton => {
        closeButton.addEventListener("click", function () {
            let popupId = this.getAttribute("data-popup-id");
            let popup = document.getElementById(popupId);
            popup.style.display = "none";
        });
    });

    window.onclick = function(event) {
        document.querySelectorAll(".popup").forEach(popup => {
            if (event.target == popup) {
                popup.style.display = "none";
            }
        });
    };
});

document.querySelectorAll('.read-form').forEach(form => {
        form.addEventListener('submit', function(event) {
            event.preventDefault();

            const formData = new FormData(form);
            const messageId = formData.get('message_id');
            const successMessage = document.getElementById('readMessage' + messageId);

            fetch(form.action, {
                method: 'POST',
                body: formData,
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    successMessage.style.display = 'block';
                    setTimeout(() => {
                        successMessage.style.display = 'none';
                    }, 1000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    });
</script>